<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyLeaveApproval;
use App\Jobs\NotifyLeaveApproved;
use App\Jobs\NotifyRejectedLeaveRequest;
use App\Models\Emp_leave_quota;
use App\Models\Leave_request;
use App\Models\Leave_request_approval;
use App\Models\Leave_request_history;
use App\Models\Log;
use App\Models\Notification_alert;
use App\Models\Position;
use App\Models\Timesheet_approver;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class LeaveApprovalController extends Controller
{
    public function leave_approval(Request $request, $yearSelected = null)
    {
        $nowYear = date('Y');
        $yearsBefore = range($nowYear - 4, $nowYear);

        $currentYear = date('Y');
        if ($yearSelected) {
            $currentYear = $yearSelected;
        }

        $checkUserPost = Auth::user()->users_detail->position->id;
        $getHighPosition = Position::where('position_level', 1)->pluck('id')->toArray();

        //code above is to check if those with id 40,45,55,60 are able to approve or not
        $directorIds = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();

        $Month = Carbon::now()->subMonth()->format('m');

        if ($request->ajax()) {
            if (in_array($checkUserPost, $getHighPosition)) {

                $query = Leave_request_approval::select('leave_request_id', DB::raw('COUNT(*) as total_rows'))
                    ->groupBy('leave_request_id');

                if ($request->month && $request->month != '-1') {
                    $query->whereMonth('created_at', $request->month);
                }

                if ($request->year && $request->year != '-1') {
                    $query->whereYear('created_at', $request->year);
                }

                // Execute the query
                $leaveRequests = $query->get();

                // Initialize an array to store valid leave request IDs
                $validLeaveRequestIds = [];

                foreach ($leaveRequests as $leaveRequest) {
                    if ($leaveRequest->total_rows == 1) {
                        // If there's only one row, check if it's for a director and pending approval
                        $singleRow = DB::table('leave_request_approval')
                            ->where('leave_request_id', $leaveRequest->leave_request_id)
                            ->first();

                        if ($singleRow && in_array($singleRow->RequestTo, $directorIds) && $singleRow->status == 15) {
                            $validLeaveRequestIds[] = $leaveRequest->leave_request_id;
                        }
                    } else {
                        // If there are more rows, check rows other than the directors
                        $otherRows = DB::table('leave_request_approval')
                            ->where('leave_request_id', $leaveRequest->leave_request_id)
                            ->whereNotIn('RequestTo', $directorIds)
                            ->get();

                        $allApproved = $otherRows->every(function ($row) {
                            return $row->status == 20; // Check if all rows are approved
                        });

                        if ($allApproved) {
                            $validLeaveRequestIds[] = $leaveRequest->leave_request_id;
                        }
                    }
                }

                if (!empty($validLeaveRequestIds)) {
                    // Fetch approvals for valid leave requests
                    $approvals = Leave_request_approval::select('*')
                        ->whereYear('created_at', $currentYear)
                        ->where('RequestTo', Auth::user()->id)
                        ->whereNotIn('status', [29, 404, 20]) // Exclude certain statuses
                        ->whereIn('leave_request_id', $validLeaveRequestIds)
                        ->groupBy('leave_request_id')
                        ->get();
                } else {
                    // Fallback case when no leave requests match the criteria
                    $approvals = DB::table('leave_request_approval')
                        ->select('*')
                        ->where('RequestTo', 'fallback_user') // Replace with a dynamic fallback
                        ->get();
                }
            } else {
                // Fetch approvals for valid leave requests with correct filters
                $approvals = Leave_request_approval::select('*')
                    ->when($request->year && $request->year != '-1', function ($q) use ($request) {
                        return $q->whereYear('created_at', $request->year);
                    })
                    ->when($request->month && $request->month != '-1', function ($q) use ($request) {
                        return $q->whereMonth('created_at', $request->month);
                    })
                    ->where('RequestTo', Auth::user()->id)
                    ->whereNotIn('status', [29, 404, 20]) // Exclude certain statuses
                    ->get();
            }

            return DataTables::of($approvals)
                ->addIndexColumn()
                ->addColumn('name', function ($approval) {
                    return $approval->leave_request->user->name ?? '-';
                })
                ->addColumn('request_date', function ($approval) {
                    return $approval->created_at->format('d-M-Y');
                })
                ->addColumn('quota_used', function ($approval) {
                    return $approval->leave_request->leave->description ?? '-';
                })
                ->addColumn('leave_dates', function ($approval) {
                    $dates = explode(',', $approval->leave_request->leave_dates);
                    $dateGroups = [];
                    $group = [];
                    $currentMonth = null;

                    foreach ($dates as $date) {
                        $formattedDate = date('d', strtotime($date));
                        $monthYear = date('F Y', strtotime($date));

                        if ($currentMonth !== $monthYear) {
                            if (!empty($group)) {
                                $dateGroups[] = $group;
                                $group = [];
                            }
                            $group['monthYear'] = $monthYear;
                            $group['dates'] = [$formattedDate];
                            $currentMonth = $monthYear;
                        } else {
                            $group['dates'][] = $formattedDate;
                        }
                    }

                    if (!empty($group)) {
                        $dateGroups[] = $group;
                    }

                    return collect($dateGroups)->map(function ($group) {
                        return implode(',', $group['dates']) . ' ' . $group['monthYear'];
                    })->implode(' - ');
                })
                ->addColumn('total_days', function ($approval) {
                    return $approval->leave_request->total_days;
                })
                ->addColumn('reason', function ($approval) {
                    return '<span class="long-text">' . e($approval->leave_request->reason) . '</span>';
                })
                ->addColumn('action', function ($approval) {
                    return '<button class="btn btn-primary btn-sm mr-2" onclick="openModal(\'approve\', ' . $approval->id . ')">
                                <i class="fas fa-fw fa-check fa-sm text-white-50"></i> Approve
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="openModal(\'reject\', ' . $approval->id . ')">
                                <i class="fas fa-fw fa-ban fa-sm text-white-50"></i> Reject
                            </button>';
                })
                ->rawColumns(['reason', 'action'])
                ->make(true);
        }
        // Render the view with the fetched approvals
        return view('approval.leave_approval', [
            'yearsBefore' => $yearsBefore,
            'Month' => $Month,
            'yearSelected' => $yearSelected,
        ]);
    }

    public function approve(Request $request, $id)
    {
        date_default_timezone_set("Asia/Jakarta");

        // Validate the approval notes (optional field)
        $validator = Validator::make($request->all(), [
            'action_notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            // Flash a session message if validation fails
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Get approvers for timesheet
        $timesheetApproversDir = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();

        // Determine the status and activity based on approvers
        $tsStatusId = in_array(Auth::user()->id, $timesheetApproversDir) ? '29' : '20';
        $activity = in_array(Auth::user()->id, $timesheetApproversDir) ? 'All Approved' : 'Approved';

        // Find the approval record
        $approve = Leave_request_approval::findOrFail($id);

        // Get the notes input (optional)
        $notes = $request->input('action_notes', '');

        // Update the approval record with the new status and notes
        $approve->update([
            'status' => $tsStatusId,
            'notes' => $notes
        ]);

        $leaveRequestId = $approve->leave_request_id;
        $leaveRequest = Leave_request::findOrFail($leaveRequestId);

        // If the leave is not of specific types, update the leave quota
        if (!in_array($leaveRequest->leave_id, [10, 20])) {
            Emp_leave_quota::updateOrCreate([
                'user_id' => $leaveRequest->req_by,
                'leave_id' => $leaveRequest->leave_id
            ], [
                'once_in_service_years' => true
            ]);
        }

        // Create a notification for the requester
        Notification_alert::create([
            'user_id' => $leaveRequest->req_by,
            'message' => "Your Leave Request has been Approved!",
            'importance' => 1
        ]);

        // Send notification emails based on approvers
        $userName = Auth::user()->name;

        if (in_array(Auth::user()->id, $timesheetApproversDir)) {
            $requestor = User::where('id', $leaveRequest->req_by)->get();
            foreach ($requestor as $req) {
                dispatch(new NotifyLeaveApproved($req, $userName));
            }
        } else {
            $approvers = Leave_request_approval::where('leave_request_id', $leaveRequestId)
                ->where('status', 15)
                ->groupBy('RequestTo')
                ->pluck('RequestTo')
                ->toArray();

            $employees = User::whereIn('id', $approvers)->get();
            foreach ($employees as $employee) {
                NotifyLeaveApproval::dispatch($employee, $leaveRequest);
            }
        }

        // Log the approval action
        Log::create([
            'user_id' => Auth::id(),
            'type' => 2,
            'message' => 'Leave Request has been approved by '. Auth::user()->name,
            'intended_for' => $leaveRequest->req_by,
            'importance' => 1
        ]);

        return redirect()->route('approval.leave')->with('success', "You approved the leave request!");
    }

    public function reject(Request $request, $id)
    {
        date_default_timezone_set("Asia/Jakarta");

        // Validate the rejection notes (optional field)
        $validator = Validator::make($request->all(), [
            'action_notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Set the status ID for rejection
        $tsStatusId = '404';

        // Find the leave request approval by ID
        $approve = Leave_request_approval::findOrFail($id);

        // Get the employee associated with the leave request
        $employee = User::find($approve->leave_request->req_by);

        // Send notification email for rejection
        dispatch(new NotifyRejectedLeaveRequest($employee, $approve));

        // Update the approval record with rejection status and notes
        $approve->update([
            'status' => $tsStatusId,
            'notes' => $request->input('action_notes', '')
        ]);

        // Get the leave request ID
        $leaveRequestId = $approve->leave_request_id;
        $leaveRequest = Leave_request::findOrFail($leaveRequestId);

        // Process leave quota updates (return quota)
        $addQuotas = Leave_request_history::where('leave_request_id', $leaveRequestId)
            ->where('req_by', $leaveRequest->req_by)
            ->get();

        try {
            foreach ($addQuotas as $addQuota) {
                $returnQuota = Emp_leave_quota::find($addQuota->emp_leave_quota_id);

                if ($returnQuota) {
                    $returnQuota->update([
                        'quota_used' => $returnQuota->quota_used - $addQuota->quota_used,
                        'quota_left' => $returnQuota->quota_left + $addQuota->quota_used
                    ]);
                } else {
                    // Handle the case where the quota record doesn't exist
                    throw new Exception("Quota record not found for ID: " . $addQuota->emp_leave_quota_id);
                }
            }
        } catch (Exception $e) {
            // Log the error and return with a failure message
            return redirect()->back()->with('error', 'Failed to adjust leave quotas.');
        }

        // Delete leave request history
        Leave_request_history::where('leave_request_id', $leaveRequestId)
            ->where('req_by', $leaveRequest->req_by)
            ->delete();

        // Create a notification for the rejected request
        Notification_alert::create([
            'user_id' => $leaveRequest->req_by,
            'message' => "Your Leave Request has been rejected!",
            'importance' => 404
        ]);

        // Log the rejection action
        Log::create([
            'user_id' => Auth::id(),
            'type' => 2,
            'message' => 'Leave Request has been Rejected by '. Auth::user()->name,
            'intended_for' => $leaveRequest->req_by,
            'importance' => 1
        ]);

        return redirect()->route('approval.leave')->with('failed', "You rejected the leave request!");
    }
}
