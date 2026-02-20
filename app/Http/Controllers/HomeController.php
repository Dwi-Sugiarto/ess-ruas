<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Emp_leave_quota;
use App\Models\Headline;
use App\Models\News_feed;
use App\Models\Notification_alert;
use App\Models\Project_assignment;
use App\Models\Project_assignment_user;
use App\Models\Reimbursement;
use App\Models\Timesheet;
use App\Models\Timesheet_approver;
use App\Models\Timesheet_detail;
use App\Models\Usr_role;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index($typeSelected = null)
    {
        // Set the default time zone to Jakarta
        date_default_timezone_set("Asia/Jakarta");
        $year = date('Y');
        $month = date('m') - 1;

        // Get the hired date of the authenticated user
        $hiredDate = Carbon::createFromFormat('Y-m-d', Auth::user()->users_detail->hired_date);

        // Get the current date
        $currentDate = Carbon::today();
        $isAnniversary = False;
        // Check if the current date is the anniversary of the hired date
        if ($currentDate->isSameDay($hiredDate)) {
            // If it's the anniversary, show the modal notification
            // Your code to display the modal notification goes here
            $isAnniversary = TRUE;
        }

        // Check if today is Monday (1) or Friday (5)
        $currentDayOfWeek = date('N');

        if ($currentDayOfWeek == 1 || $currentDayOfWeek == 5) {
            //get quotes
            $quote = Inspiring::quote();
            // Get quotes data from the cache
            if ($currentDayOfWeek == 1) {
                Session::flash('quotes', 'Monday Quotes : ' . $quote);
            } elseif ($currentDayOfWeek == 5){
                Session::flash('quotes', 'Friday Quotes : ' . $quote);
            }
        }

        $headline = Campaign::orderBy('updated_at', 'desc')->take(min(Campaign::count(), 12))->get();

        try {
            $roles = Auth::user()->role_id()->pluck('role_name')->toArray();
            if (!session()->has('allowed_roles')) {
                session()->put('allowed_roles', $roles);
            }
        } catch (\Exception $e) {
            // Do nothing
        }

        // Get the current year and month
        $currentYear = now()->year;
        $currentMonth = now()->month;

        // Set the start date and end date for the current month
        $startDate = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $endDate = Carbon::create($currentYear, $currentMonth)->endOfMonth();

        // Fetch data for the current month and user
        $findAssignment = Project_assignment_user::where('user_id', Auth::id())
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('periode_start', '<=', $endDate->format('Y-m-d'))
                    ->where('periode_end', '>=', $startDate->format('Y-m-d'));
            })
            ->get();

        // Count the number of records
        $countAssignments = $findAssignment->count();

        // Retrieve the employees with the most total assignments
        $employeesWithMostAssignments = Project_assignment_user::select('user_id')
        ->where(function ($query) use ($startDate, $endDate) {
            $query->where('periode_start', '<=', $endDate->format('Y-m-d'))
                ->where('periode_end', '>=', $startDate->format('Y-m-d'));
        })
        ->selectRaw('COUNT(*) as total_assignments')
        ->groupBy('user_id')
        ->orderByDesc('total_assignments')
        ->take(5)
        ->pluck('user_id');

        $reimbursementCount = Reimbursement::where('f_req_by', Auth::id())->whereYear('created_at', $currentYear)->count();

        $empLeaveQuotaAnnual = Emp_leave_quota::where('user_id', Auth::user()->id)
            ->where('leave_id', 10)
            ->where('expiration', '>=', date('Y-m-d'))
            ->sum('quota_left');
        $empLeaveQuotaWeekendReplacement = Emp_leave_quota::where('user_id', Auth::user()->id)
            ->where('leave_id', 100)
            ->where('expiration', '>=', date('Y-m-d'))
            ->sum('quota_left');
        $empLeaveQuotaFiveYearTerm = Emp_leave_quota::where('expiration', '>=', date('Y-m-d'))
            ->where('user_id', Auth::user()->id)
            ->where('leave_id', 20)
            ->sum('quota_left');
        $totalQuota = $empLeaveQuotaAnnual + $empLeaveQuotaFiveYearTerm + $empLeaveQuotaWeekendReplacement;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month)->endOfMonth();
        $ts_approver = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();
        $new_approver_ids = ['julyansyah', 'suryadi']; // Replace with the actual IDs of the new approvers
        foreach ($new_approver_ids as $new_approver_id) {
            array_push($ts_approver, $new_approver_id);
        }


        // Retrieve company project IDs
        $getCompanyProjectIds = Project_assignment::where('company_project_id', 3)->pluck('task_id')->toArray();

        // Retrieve user assignments for company projects
        $getUsersExcluded = Project_assignment_user::where('role', "PM")->groupBy('user_id')->pluck('user_id')->toArray();

        // Construct the activities query
        $activitiesQuery = Timesheet::select(
                'ts_user_id',
                DB::raw('SEC_TO_TIME(MIN(TIME_TO_SEC(ts_from_time))) as earliest_come_time'),
                DB::raw('COUNT(DISTINCT DATE(ts_date)) as attendance_days_count')
            )
            ->whereBetween('ts_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->whereNotIn('ts_task', ['Sick', 'Other']); // Exclude specific tasks

        // Apply conditions based on the selected type
        if ($typeSelected) {
            if ($typeSelected == 1) {
                $activitiesQuery->whereIn('ts_location', ['HO'])->whereRaw('TIME(ts_from_time) < ?', ['08:00:00']); // Filter for tasks in the HO location and before 8 AM
            } elseif ($typeSelected == 2) {
                $activitiesQuery->whereIn('ts_task_id', $getCompanyProjectIds)
                    ->whereRaw('TIME(ts_from_time) < ?', ['18:00:00'])
                    ->whereNotIn('ts_user_id', $getUsersExcluded); // Filter for tasks in company projects, before 6 PM, and assigned users
            }
        } else {
            // Default condition for type not selected
            $activitiesQuery->whereIn('ts_location', ['HO'])->whereRaw('TIME(ts_from_time) < ?', ['08:00:00']); // Default: tasks in HO location and before 8 AM
        }

        // Exclude approvers
        // $activitiesQuery->whereNotIn('ts_user_id', $ts_approver);

        // Group and order the results
        $activities = $activitiesQuery->groupBy('ts_user_id')
            ->orderByDesc('attendance_days_count')
            ->paginate(5); // Specify items per page here


        // Transform the result into an array
        $activitiesArray = [];
        foreach ($activities as $activity) {
            // Attempt to parse the earliest_come_time field with multiple formats
            $earliestComeTime = null;
            if (strpos($activity->earliest_come_time, '.') !== false) {
                // Handle format like '07:00:00.000000'
                $earliestComeTime = Carbon::createFromFormat('H:i:s.u', $activity->earliest_come_time)->format('H:i');
            } else {
                // Handle format like '07:00:00'
                $earliestComeTime = Carbon::createFromFormat('H:i:s', $activity->earliest_come_time)->format('H:i');
            }

            // If parsing failed, provide a default value
            if (!$earliestComeTime) {
                $earliestComeTime = 'N/A';
            }

            $data = [
                'ts_user_id' => $activity->user->name,
                'ts_user_age' => Carbon::parse($activity->user->users_detail->usr_dob)->age,
                'ts_user_profile_pic' => $activity->user->users_detail->profile_pic ? url('/images_storage/'.$activity->user->users_detail->profile_pic) : asset('img/PC-01A.png'),
                'earliest_come_time' => $earliestComeTime,
                'attendance_days_count' => $activity->attendance_days_count,
            ];
            $activitiesArray[] = $data;
        }

        $Month = Carbon::now()->subMonth()->format('m');
        $Year = date('Y');
        $approvals = Timesheet_detail::select('*')
            ->where('RequestTo', Auth::user()->id)
            ->where('ts_status_id', 20)
            ->where('month_periode', $Year . intval($Month))
            ->groupBy('user_timesheet', 'month_periode')
            ->count();

        $yearMonth = now()->subMonth()->format('Y') . now()->subMonth()->format('n'); // Output like 20248

        $timesheetSubmissionCheck = Timesheet_detail::where('month_periode', $yearMonth)
            ->where('user_timesheet', Auth::user()->id)
            ->where('ts_status_id', 15)
            ->orderBy('created_at', 'desc')
            ->count();

        $notifications = Notification_alert::where('user_id', Auth::user()->id)
            ->orderByRaw('read_stat = 1')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

       return view('home', compact('approvals', 'notifications', 'empLeaveQuotaAnnual', 'activities', 'typeSelected', 'countAssignments', 'activitiesArray', 'isAnniversary', 'headline', 'reimbursementCount', 'totalQuota', 'timesheetSubmissionCheck'));
    }

    public function notification_indev()
    {
        Session::flash('warning',"That page is still under development! Thankyou for your patience :)");
        return redirect('dashboard');
    }

    public function changeStatus($id)
    {
        try {
            // Retrieve the notification
            $notification = Notification_alert::findOrFail($id);

            // Update the status
            $notification->update(['read_stat' => true]);

            if ($notification->type) {
                // Update other rows with the same type and month_periode
                Notification_alert::where('type', $notification->type)
                    ->where('month_periode', $notification->month_periode)
                    ->where('user_id', Auth::id())
                    ->where('id', '!=', $id)
                    ->update(['read_stat' => true]);
            }

            return response()->json(['success' => 'read.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
