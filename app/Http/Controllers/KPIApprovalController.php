<?php

namespace App\Http\Controllers;

use App\Models\KPI_Approval;
use App\Models\Position;
use App\Models\Timesheet_approver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\KPI;
use App\Models\Quarter;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Usr_role;
use App\Models\Department;
use App\Models\PencapaianKPI;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KPIApprovalController extends Controller
{
    public function index($yearSelected = null)
    {
        $nowYear = date('Y');
        $yearsBefore = range($nowYear - 4, $nowYear);

        $currentYear = date('Y');
        if ($yearSelected) {
            $currentYear = $yearSelected;
        }

        // Get the current day of the month
        $currentDay = date('j');

        $checkUserPost = Auth::user()->users_detail->position->id;
        $getHighPosition = Position::where('position_level', 1)->pluck('id')->toArray();

        //code above is to check if those with id 40,45,55,60 are able to approve or not
        $ts_approver = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();

        $approvalIds = KPI_Approval::whereYear('created_at', $currentYear)
            ->where('RequestTo', Auth::user()->id)
            ->pluck('kpi_pencapaian_id');

        // Check if the current day is within the range 5-8
        if ($currentDay >= 1 && $currentDay <= 31) {
            if (in_array($checkUserPost, $getHighPosition) || in_array(Auth::id(), $ts_approver)) {
                $approvals = PencapaianKPI::whereIn('id', $approvalIds)
                ->whereYear('created_at', $currentYear)
                ->where('status_id', 30)
                ->get();
            } else {
                $approvals = PencapaianKPI::whereIn('id', $approvalIds)
                ->whereYear('created_at', $currentYear)
                ->where('status_id', 20)
                ->get();
            }
            return view('approval.kpi_approval', ['approvals' => $approvals, 'yearsBefore' => $yearsBefore, 'yearSelected' => $yearSelected]);
        } else {
            // Handle the case when the date is not within the range
            return redirect()->back()->with('failed', 'Today this page has been restricted, try again later...');
        }
    }

    public function preview_pencapaian($kpi, $quarterSelected, $currentYear, $userId, $kpiAchievementId)
    {
        $quarters = Quarter::all();

        $pencapaianQuery = function ($query) use ($currentYear, $quarterSelected, $quarters, $userId) {
            $query->whereYear('periode_start', $currentYear)
                ->whereYear('periode_end', $currentYear)
                ->where('user_id', $userId)
                ->where('status_id', 29)
                ->when($quarterSelected != -1, function ($query) use ($quarters, $quarterSelected) {
                    $getQuarter = $quarters->find($quarterSelected);
                    $query->where(function($query) use ($getQuarter) {
                        $query->whereMonth('periode_start', '>=', $getQuarter->month_start)
                            ->whereMonth('periode_start', '<=', $getQuarter->month_end)
                            ->orWhere(function($query) use ($getQuarter) {
                                $query->whereMonth('periode_end', '>=', $getQuarter->month_start)
                                        ->whereMonth('periode_end', '<=', $getQuarter->month_end);
                            });
                    });
                })
                ->orderBy('periode_start', 'asc');
        };


        $pencapaianQueryYearly = function ($query) use ($currentYear, $userId) {
            $query->whereYear('periode_start', $currentYear)
                ->whereYear('periode_end', $currentYear)
                ->where('status_id', 29)
                ->where('user_id', $userId)
                ->orderBy('periode_start', 'asc');
        };


        $pencapaianQueryAll = function ($query) use ($currentYear, $quarterSelected, $quarters, $userId) {
            $query->whereYear('periode_start', $currentYear)
                ->whereYear('periode_end', $currentYear)
                ->where('user_id', $userId)
                ->when($quarterSelected != -1, function ($query) use ($quarters, $quarterSelected) {
                    $getQuarter = $quarters->find($quarterSelected);
                    $query->where(function($query) use ($getQuarter) {
                        $query->whereMonth('periode_start', '>=', $getQuarter->month_start)
                            ->whereMonth('periode_start', '<=', $getQuarter->month_end)
                            ->orWhere(function($query) use ($getQuarter) {
                                $query->whereMonth('periode_end', '>=', $getQuarter->month_start)
                                        ->whereMonth('periode_end', '<=', $getQuarter->month_end);
                            });
                    });
                })
                ->orderBy('periode_start', 'asc');
        };

        $kpiItem = KPI::where('id', $kpi)
            ->with(['pencapaian' => $pencapaianQuery])
            ->first();

        $kpiItemYearly = KPI::where('id', $kpi)
            ->with(['pencapaian' => $pencapaianQueryYearly])
            ->first();

        $kpiItemAll = KPI::where('id', $kpi)
            ->with(['pencapaian' => $pencapaianQueryAll])
            ->first();

        if($kpiItem->isPercentage == true){
            // Percentage-based KPI
            $kpiTarget = $kpiItem->target; // Cap the target at 100%
            $averageScore = $kpiItem->pencapaian->count() > 0
                            ? $kpiItem->pencapaian->sum('score') / $kpiItem->pencapaian->count()
                            : 0;
            $percentage = ($kpiTarget > 0) ? min(($averageScore / $kpiTarget) * 100, 100) : 0;

            // Yearly
            $kpiTargetYearly = $kpiItem->target; // Cap at 100% for yearly as well
            $yearlyAverageScore = $kpiItemYearly->pencapaian->count() > 0
                                ? $kpiItemYearly->pencapaian->sum('score') / $kpiItemYearly->pencapaian->count()
                                : 0;
            $percentageYearly = ($kpiTargetYearly > 0) ? min(($yearlyAverageScore / $kpiTargetYearly) * 100, 100) : 0;
        } else {
            // Number-based KPI
            $kpiTarget = $kpiItem->target / 4; // Quarterly target for number-based KPIs
            $totalAchieved = $kpiItem->pencapaian->sum('score');
            $percentage = ($kpiTarget > 0) ? min(($totalAchieved / $kpiTarget) * 100, 100) : 0;

            // Yearly
            $kpiTargetYearly = $kpiItem->target;
            $totalAchievedYearly = $kpiItemYearly->pencapaian->sum('score');
            $percentageYearly = ($kpiTargetYearly > 0) ? min(($totalAchievedYearly / $kpiTargetYearly) * 100, 100) : 0;
        }

        $quarter = Quarter::find($quarterSelected);
        $quarterStart = $quarter->month_start;
        $quarterEnd = $quarter->month_end;

        $startDate = Carbon::create($currentYear, $quarterStart, 1);
        $endDate = Carbon::create($currentYear, $quarterEnd, 1)->endOfMonth();

        $getQuarter = Quarter::all();
        $selectedUser = User::find($userId);

        $checkStatus = KPI_Approval::where('kpi_pencapaian_id', $kpiAchievementId)->where('RequestTo', Auth::id())->first();

        return view('approval.preview_kpi_approval', [
            'kpiItem' => $kpiItem,
            'kpiItemYearly' => $kpiItemYearly,
            'quarters' => $getQuarter,
            'percentage' => $percentage,
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'selectedQuarter' => $quarterSelected,
            'runningQuarter' => $quarter,
            'target' => $kpiTarget,
            'percentageYearly' => $percentageYearly,
            'selectedUser' => $selectedUser,
            'kpiItemAll' => $kpiItemAll,
            'checkStatus' => $checkStatus
        ]);
    }

    public function approve(Request $request, $id)
    {
        date_default_timezone_set("Asia/Jakarta");

        // Validate the approval notes (optional field)
        $validator = Validator::make($request->all(), [
            'approval_notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            // Flash a session message if validation fails
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Get approvers for timesheet
        $timesheetApproversDir = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();

        // Determine the status and activity based on approvers
        $tsStatusId = in_array(Auth::user()->id, $timesheetApproversDir) ? '29' : '30';

        // Find the approval record
        $approve = PencapaianKPI::findOrFail($id);

        // Update the approval record with the new status and notes
        $approve->update([
            'status_id' => $tsStatusId,
        ]);

        KPI_Approval::where('kpi_pencapaian_id', $id)->where('RequestTo', Auth::id())->update(['status' => true]);

        return response()->json(['success' => true, 'message' => 'Achievement approved successfully']);
    }

    public function reject(Request $request, $id)
    {
        date_default_timezone_set("Asia/Jakarta");

        // Validate the approval notes (optional field)
        $validator = Validator::make($request->all(), [
            'reject_notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            // Flash a session message if validation fails
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Get approvers for timesheet
        $timesheetApproversDir = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();

        // Find the approval record
        $approve = PencapaianKPI::findOrFail($id);

        // Update the approval record with the new status and notes
        $approve->update([
            'status_id' => 404,
        ]);

        KPI_Approval::where('kpi_pencapaian_id', $id)->where('RequestTo', Auth::id())->update(['status' => true]);

        return response()->json(['success' => true, 'message' => 'Achievement rejected successfully']);
    }
}
