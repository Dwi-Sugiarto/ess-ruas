<?php

namespace App\Http\Controllers;

use App\Models\Company_project;
use App\Models\Department;
use App\Models\Leave_request;
use App\Models\Leave_request_approval;
use App\Models\Project_assignment_user;
use App\Models\Reimbursement;
use App\Models\Reimbursement_item;
use App\Models\Timesheet;
use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function getData($month = null, $year = null)
    {
        date_default_timezone_set("Asia/Jakarta");
        $currentDate = date('Y-m-d');
        $month = $month ?? date('m');
        $year = $year ?? date('Y');

        $startOfMonth = date("$year-$month-01");
        $endOfMonth = date("$year-$month-t");

        $totalEmployees = User::whereHas('users_detail', function ($query) {
            $query->where('status_active', 'Active');
        })->count();
        $totalDepartment = Department::count();

        $currentDateLeave = date('m/d/Y'); // Format current date to match DB format

        $totalEmployeesOnLeaveToday = Leave_request::where('leave_dates', 'REGEXP', "(^|, ){$currentDateLeave}(,|$)")->count();

        $totalEmployeesProbation = User::whereHas('users_detail', function ($query) {
            $query->where('employee_status', 'Probation');
        })->count();

        $totalEmployeesExited = User::whereHas('users_detail', function ($query) use ($month, $year) {
            $query->whereMonth('resignation_date', $month)->whereYear('resignation_date', $year);
        })->count();

        $totalPendingLeaveRequestApproval = Leave_request_approval::where('status', 15)->count();

        $totalEmployeesCheckedInToday = Timesheet::where('ts_date', $currentDate)->groupBy('ts_user_id', 'ts_date')->count();

        $totalProjectActive = Company_project::where('periode_start', '<=', $startOfMonth)
            ->where('periode_end', '>=', $endOfMonth)
            ->count();

        $totalEmployeesExit = User::whereHas('users_detail', function ($query) {
            $query->where('status_active', 'Non Active');
        })->count();

        $totalReimbursementFormThisMonth = Reimbursement::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();

        $totalDisbursementAmount = Reimbursement_item::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get(['approved_amount'])
            ->map(function ($item) {
                // Remove all non-numeric characters except dots
                $cleaned = preg_replace('/[^0-9]/', '', $item->approved_amount);
                return (float) $cleaned; // Convert to float instead of int
            })->sum();

        $totalDisbursementAmount = number_format($totalDisbursementAmount, 0, ',', '.');

        $totalAssignmentActive = Project_assignment_user::where('periode_start', '<=', $startOfMonth)
            ->where('periode_end', '>=', $endOfMonth)
            ->count();

        $result = $this->getHolidaySummary($startOfMonth);
        $totalHolidayThisMonth = $result['totalHolidayThisMonth'];

        return response()->json([
            'totalEmployees' => $totalEmployees,
            'totalDepartment' => $totalDepartment,
            'totalHolidayThisMonth' => $totalHolidayThisMonth,
            'totalEmployeesOnLeaveToday' => $totalEmployeesOnLeaveToday,
            'totalEmployeesProbation' => $totalEmployeesProbation,
            'totalPendingLeaveRequestApproval' => $totalPendingLeaveRequestApproval,
            'totalEmployeesCheckedInToday' => $totalEmployeesCheckedInToday,
            'totalProjectActive' => $totalProjectActive,
            'totalEmployeesExit' => $totalEmployeesExit,
            'totalReimbursementFormThisMonth' => $totalReimbursementFormThisMonth,
            'totalAssignmentActive' => $totalAssignmentActive,
            'totalEmployeesExited' => $totalEmployeesExited,
            'totalDisbursementAmount' => $totalDisbursementAmount
        ]);
    }

    public function getCheckInData($month, $year)
    {
        $data = Timesheet::select(
                DB::raw("DAY(ts_date) as day"),
                DB::raw("
                    CASE
                        WHEN TIME(ts_from_time) >= '08:00:00' AND TIME(ts_from_time) < '09:00:00' THEN '08:00-09:00'
                        WHEN TIME(ts_from_time) >= '09:00:00' AND TIME(ts_from_time) < '10:00:00' THEN '09:00-10:00'
                        WHEN TIME(ts_from_time) >= '10:00:00' AND TIME(ts_from_time) < '11:00:00' THEN '10:00-11:00'
                        WHEN TIME(ts_from_time) >= '11:00:00' AND TIME(ts_from_time) < '12:00:00' THEN '11:00-12:00'
                        WHEN TIME(ts_from_time) >= '12:00:00' AND TIME(ts_from_time) < '13:00:00' THEN '12:00-13:00'
                        WHEN TIME(ts_from_time) >= '13:00:00' AND TIME(ts_from_time) < '14:00:00' THEN '13:00-14:00'
                        WHEN TIME(ts_from_time) >= '14:00:00' AND TIME(ts_from_time) < '15:00:00' THEN '14:00-15:00'
                        WHEN TIME(ts_from_time) >= '15:00:00' AND TIME(ts_from_time) < '16:00:00' THEN '15:00-16:00'
                        WHEN TIME(ts_from_time) >= '16:00:00' AND TIME(ts_from_time) < '17:00:00' THEN '16:00-17:00'
                        WHEN TIME(ts_from_time) >= '17:00:00' AND TIME(ts_from_time) < '18:00:00' THEN '17:00-18:00'
                        WHEN TIME(ts_from_time) >= '18:00:00' AND TIME(ts_from_time) < '19:00:00' THEN '18:00-19:00'
                    END AS check_in_range
                "),
                DB::raw("COUNT(DISTINCT ts_user_id) as employee_count")
            )
            ->whereMonth('ts_date', $month)
            ->whereYear('ts_date', $year)
            ->groupBy('day', 'check_in_range')
            ->orderBy('day')
            ->orderBy('check_in_range')
            ->get();

        return response()->json($data);
    }

    public function getProjectAllocationData($month, $year)
    {
        $currentDate = Carbon::create($year, $month, 1)->format('Y-m-d');

        $data = Project_assignment_user::where('periode_start', '<=', $currentDate)
            ->where('periode_end', '>=', $currentDate)
            ->with('company_project')
            ->select('company_project_id', DB::raw('COUNT(DISTINCT user_id) as employee_count'))
            ->groupBy('company_project_id')
            ->get();

        return response()->json($data);
    }

    public function getDisbursementData($year)
    {
        $data = collect(range(1, 12))->map(function ($month) use ($year) {
            $totalDisbursementAmount = Reimbursement_item::whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->get(['approved_amount'])
                ->map(function ($item) {
                    // Remove all non-numeric characters except dots
                    $cleaned = preg_replace('/[^0-9]/', '', $item->approved_amount);
                    return (float) $cleaned; // Convert to float
                })->sum();

            return [
                'month' => Carbon::create($year, $month, 1)->format('M Y'),
                'amount' => $totalDisbursementAmount
            ];
        });

        return response()->json($data);
    }

    function getHolidaySummary($date)
    {
        $cachedData = Cache::get('holiday_data');
        $maxAttempts = 5;
        $attempts = 0;

        $dateTime = new DateTime($date);
        $yearToCheck = $dateTime->format('Y');
        $monthToCheck = $dateTime->format('m'); // Extract the month
        $isCurrentYear = ($yearToCheck == date('Y'));

        while (!$cachedData && $attempts < $maxAttempts) {
            try {
                $localFilePath = public_path($isCurrentYear ? "current_holidays.json" : "holidays_indonesia.json");
                $json = file_exists($localFilePath)
                    ? file_get_contents($localFilePath)
                    : file_get_contents("https://raw.githubusercontent.com/guangrei/APIHariLibur_V2/main/calendar.json");

                $array = json_decode($json, true);
                Cache::put('holiday_data', $array, 60 * 24); // Cache for 24 hours
                $cachedData = $array;
            } catch (Exception $e) {
                sleep(1);
                $attempts++;
            }
        }

        // Return null if data couldn't be fetched
        if (!$cachedData) {
            return null;
        }

        // Count total holidays in the current month
        $totalHolidayThisMonth = collect($cachedData)
            ->filter(fn($holiday, $key) => str_starts_with($key, "{$yearToCheck}-{$monthToCheck}") && $holiday['holiday'] === true)
            ->count();

        // Get holiday summary if the date exists
        $dateToCheck = $dateTime->format('Y-m-d');
        $summary = $cachedData[$dateToCheck]['summary'][0] ?? null;

        return [
            'summary' => $summary,
            'totalHolidayThisMonth' => $totalHolidayThisMonth
        ];
    }
}
