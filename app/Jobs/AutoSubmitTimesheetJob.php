<?php

namespace App\Jobs;

use App\Models\Cutoffdate;
use App\Models\Project_assignment;
use App\Models\Project_assignment_user;
use App\Models\Timesheet;
use App\Models\Timesheet_approver;
use App\Models\Timesheet_detail;
use App\Models\User;
use App\Models\UserPref;
use App\Models\Usr_role;
use Carbon\Carbon;
use DateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class AutoSubmitTimesheetJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Your timesheet auto-submit logic goes here.
        // Use $this->user to access the user object.

        // Example:
        $user = $this->user;

        // Get the current date
        $currentDate = Carbon::now();

        // Calculate the previous month
        $previousMonth = $currentDate->subMonth();

        // Obtain the previous month and year separately
        $year = $previousMonth->year;
        $month = $previousMonth->month;

        // Convert the passed month to an integer
        $month = intval($month);

        $dateCut = Cutoffdate::find(1);
        $currentDay = date('j');

        // Get the cutoff date for submitting timesheets (7th of the next month)
        $cutoffDate = Carbon::create($year, $month)->addMonths(1)->startOfMonth()->addDays(($dateCut->closed_date - 1));

        // Check if the current date is on or after the start date AND on or before the cutoff date
        // if ($currentDate->gte($startDate) && $currentDate->lte($cutoffDate)) {
        if ($currentDay >= $dateCut->start_date && $currentDay <= $dateCut->closed_date) {
            // Allow access to the page
            // Get the start and end dates for the selected month
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month)->endOfMonth();

            // Get the Timesheet records between the start and end dates
            $tsOfTheMonth = Timesheet::whereBetween('ts_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->orderBy('ts_id_date', 'asc')->where('ts_user_id', $user->id)->get();

            $userId = $user->id;

            $subquery = DB::table('timesheet')
                ->select('ts_task', 'ts_location', 'ts_user_id', 'ts_task_id', 'ts_id_date', 'allowance')
                ->selectRaw('MAX(CAST(incentive AS DECIMAL(10, 2))) AS max_incentive')
                ->selectRaw('TIMEDIFF(STR_TO_DATE(ts_to_time, "%H:%i"), STR_TO_DATE(ts_from_time, "%H:%i")) AS work_duration')
                ->selectRaw('ROW_NUMBER() OVER (
                                PARTITION BY ts_id_date
                                ORDER BY
                                    CAST(incentive AS DECIMAL(10, 2)) DESC,
                                    TIMEDIFF(STR_TO_DATE(ts_to_time, "%H:%i"), STR_TO_DATE(ts_from_time, "%H:%i")) DESC
                            ) AS rn')
                ->whereBetween('ts_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->where('ts_user_id', $userId)
                ->groupBy('ts_id_date', 'ts_task', 'ts_location', 'ts_user_id', 'ts_task_id', 'allowance', 'ts_from_time', 'ts_to_time');

            $sql = '(' . $subquery->toSql() . ') as subquery';

            $results = DB::table(DB::raw($sql))
                ->mergeBindings($subquery)
                ->select('ts_task', 'ts_location', 'ts_user_id', 'max_incentive as incentive', 'ts_task_id', 'allowance as max_allowance', DB::raw('COUNT(*) as total_rows'))
                ->where('rn', 1)
                ->groupBy('ts_task', 'ts_location', 'ts_user_id', 'ts_task_id', 'max_allowance')
                ->get();


            // echo "Total days: " . $totalDays;
            $checkUserDept = $user->users_detail->department->id;

            $approvalGA = Timesheet_approver::whereIn('id', [10, 45])->get();
            $approvalFinance = Timesheet_approver::whereIn('id', [15, 45])->get();
            $approvalSales = Timesheet_approver::whereIn('id', [50, 55])->get();
            $approvalHCM = Timesheet_approver::whereIn('id', [10, 60])->get();
            $approvalService = Timesheet_approver::whereIn('id', [20, 40])->get();

            $checkUserRole = Usr_role::where('user_id', $user->id)->pluck('role_name')->toArray();
            $serviceDirOnly = ["pc"];
            $gaDirOnly = ["hr"]; //1

            Timesheet_detail::updateOrCreate([
                'user_id' => $user->id,
                'activity' => 'Submitted',
                'month_periode' => $year . intval($month),
            ], [
                'ts_status_id' => 15,
                'date_submitted' => date('Y-m-d'),
                'workhours' => '-',
                'note' => '',
                'ts_task' => '-',
                'RequestTo' => '-',
                'user_timesheet' => $user->id
            ]);
            $empApproval = [];
            $totalIncentive = 0;
            // var_dump($countRows);
            foreach ($results as $row) {
                $test = Project_assignment::where('id', $row->ts_task_id)->pluck('company_project_id')->first();
                // $test2 = Project_assignment_user::where('role', "PM")->where('company_project_id', $test)->where('periode_end', '>=', date('Y-m-d'))->pluck('user_id')->first();
                $getPM = Project_assignment_user::where('role', "PM")
                    ->where('company_project_id', $test)
                    ->where('periode_end', '>=', date('Y-m-d'))
                    ->pluck('user_id');
                $pa = Project_assignment_user::where('role', "PA")->where('company_project_id', $test)->where('periode_end', '>=', date('Y-m-d'))->pluck('user_id')->first();
                $checkRole = Project_assignment_user::where('user_id', $user->id)->where('project_assignment_id', $row->ts_task_id)->pluck('role')->first();

                $countIncentive = $row->total_rows * $row->incentive;

                $countAllowance = $row->total_rows * $row->max_allowance;

                $totalIncentive = $countIncentive;
                $totalAllowances = $countAllowance;
                switch ($row->ts_task) {
                    case "HO":
                    case "Sick":
                    case "StandbyLK":
                    case "StandbyLN":
                    case "Other":
                    case "Absent":
                        switch ($checkUserDept) {
                            case 4:
                                if (in_array('finance_staff', $user->role_id()->pluck('role_name')->toArray())) {
                                    foreach ($approvalFinance as $approverFinance) {
                                        $newArrayFm = [
                                            'name' => $approverFinance->approver,
                                            'task' => $row->ts_task,
                                            'location' => $row->ts_location,
                                            'mandays' => $row->total_rows,
                                            'role' => $checkRole,
                                            'task_id' => $row->ts_task_id,
                                            'total_incentive' => $totalIncentive,
                                            'total_allowance' => $totalAllowances,
                                            'priority' => 1,
                                        ];
                                        $empApproval[] = $newArrayFm;
                                    }
                                } else {
                                    if (!empty(array_intersect($gaDirOnly, $checkUserRole))) {
                                        $newArrayS = [
                                            'name' => Timesheet_approver::where('id', 45)->pluck('approver')->first(),
                                            'task' => $row->ts_task,
                                            'location' => $row->ts_location,
                                            'mandays' => $row->total_rows,
                                            'role' => $checkRole,
                                            'task_id' => $row->ts_task_id,
                                            'total_incentive' => $totalIncentive,
                                            'total_allowance' => $totalAllowances,
                                            'priority' => 1,
                                        ];
                                        $empApproval[] = $newArrayS;
                                    } else {
                                        foreach ($approvalGA as $approverGa) {
                                            $newArrayHO = [
                                                'name' => $approverGa->approver,
                                                'task' => $row->ts_task,
                                                'location' => $row->ts_location,
                                                'mandays' => $row->total_rows,
                                                'role' => $checkRole,
                                                'task_id' => $row->ts_task_id,
                                                'total_incentive' => $totalIncentive,
                                                'total_allowance' => $totalAllowances,
                                                'priority' => 1,
                                            ];
                                            $empApproval[] = $newArrayHO;
                                        }
                                    }
                                }
                                break;
                            case 2:
                                foreach ($approvalService as $approverService) {
                                    $newArrayService = [
                                        'name' => $approverService->approver,
                                        'task' => $row->ts_task,
                                        'location' => $row->ts_location,
                                        'mandays' => $row->total_rows,
                                        'role' => $checkRole,
                                        'task_id' => $row->ts_task_id,
                                        'total_incentive' => $totalIncentive,
                                        'total_allowance' => $totalAllowances,
                                        'priority' => 1,
                                    ];
                                    $empApproval[] = $newArrayService;
                                }
                                break;
                            case 3:
                                foreach ($approvalGA as $approverGa) {
                                    $newArrayHO = [
                                        'name' => $approverGa->approver,
                                        'task' => $row->ts_task,
                                        'location' => $row->ts_location,
                                        'mandays' => $row->total_rows,
                                        'role' => $checkRole,
                                        'task_id' => $row->ts_task_id,
                                        'total_incentive' => $totalIncentive,
                                        'total_allowance' => $totalAllowances,
                                        'priority' => 1,
                                    ];
                                    $empApproval[] = $newArrayHO;
                                }
                                break;
                            case 1:
                                foreach ($approvalSales as $approverSales) {
                                    $newArrayHO = [
                                        'name' => $approverSales->approver,
                                        'task' => $row->ts_task,
                                        'location' => $row->ts_location,
                                        'mandays' => $row->total_rows,
                                        'role' => $checkRole,
                                        'task_id' => $row->ts_task_id,
                                        'total_incentive' => $totalIncentive,
                                        'total_allowance' => $totalAllowances,
                                        'priority' => 1,
                                    ];
                                    $empApproval[] = $newArrayHO;
                                }
                                break;
                        }
                        break;
                    case "Training":
                    case "Absent":
                    case "Absent":
                        foreach ($approvalHCM as $approverHCM) {
                            $newArrayHO = [
                                'name' => $approverHCM->approver,
                                'task' => $row->ts_task,
                                'location' => $row->ts_location,
                                'mandays' => $row->total_rows,
                                'role' => $checkRole,
                                'task_id' => $row->ts_task_id,
                                'total_incentive' => $totalIncentive,
                                'total_allowance' => $totalAllowances,
                                'priority' => 1,
                            ];
                            $empApproval[] = $newArrayHO;
                        }
                        break;
                    case "Trainer":
                    case "Presales":
                        foreach ($approvalSales as $approverSales) {
                            $newArrayPresales = [
                                'name' => $approverSales->approver,
                                'task' => $row->ts_task,
                                'location' => $row->ts_location,
                                'mandays' => $row->total_rows,
                                'role' => $checkRole,
                                'task_id' => $row->ts_task_id,
                                'total_incentive' => $totalIncentive,
                                'total_allowance' => $totalAllowances,
                                'priority' => 1,
                            ];
                            $empApproval[] = $newArrayPresales;
                        }
                        break;
                    default:
                        $tsExceptProject = Project_assignment::where('id', $row->ts_task_id)->get();
                        if ($tsExceptProject->isEmpty()) {
                            foreach ($approvalGA as $approverGa) {
                                $newArrayHO = [
                                    'name' => $approverGa->approver,
                                    'task' => $row->ts_task,
                                    'location' => $row->ts_location,
                                    'mandays' => $row->total_rows,
                                    'role' => $checkRole,
                                    'task_id' => $row->ts_task_id,
                                    'total_incentive' => $totalIncentive,
                                    'total_allowance' => $totalAllowances,
                                    'priority' => 1,
                                ];
                                $empApproval[] = $newArrayHO;
                            }
                        } else {
                            switch (true) {
                                case (array_intersect($serviceDirOnly, $checkUserRole)):
                                    $newArrayS = [
                                        'name' => Timesheet_approver::where('id', 40)->pluck('approver')->first(),
                                        'task' => $row->ts_task,
                                        'location' => $row->ts_location,
                                        'mandays' => $row->total_rows,
                                        'role' => $checkRole,
                                        'task_id' => $row->ts_task_id,
                                        'total_incentive' => $totalIncentive,
                                        'total_allowance' => $totalAllowances,
                                        'priority' => 1,
                                    ];
                                    $empApproval[] = $newArrayS;
                                break;
                                default:
                                if(!$getPM->isEmpty()){
                                    foreach($getPM as $pm){
                                        if($user->id == $pm){
                                            break;
                                        }
                                        $newArrayPM = [
                                            'name' => $pm,
                                            'task' => $row->ts_task,
                                            'location' => $row->ts_location,
                                            'mandays' => $row->total_rows,
                                            'role' => $checkRole,
                                            'task_id' => $row->ts_task_id,
                                            'total_incentive' => $totalIncentive,
                                            'total_allowance' => $totalAllowances,
                                            'priority' => 3,
                                        ];
                                        $empApproval[] = $newArrayPM;
                                    }
                                }
                                if(!$pa == NULL){
                                    $newArrayPA = [
                                        'name' => $pa,
                                        'task' => $row->ts_task,
                                        'location' => $row->ts_location,
                                        'mandays' => $row->total_rows,
                                        'role' => $checkRole,
                                        'task_id' => $row->ts_task_id,
                                        'total_incentive' => $totalIncentive,
                                        'total_allowance' => $totalAllowances,
                                        'priority' => 4,
                                    ];
                                    $empApproval[] = $newArrayPA;
                                }
                                foreach($approvalService as $approverService){
                                    $newArrayS = [
                                        'name' => $approverService->approver,
                                        'task' => $row->ts_task,
                                        'location' => $row->ts_location,
                                        'mandays' => $row->total_rows,
                                        'role' => $checkRole,
                                        'task_id' => $row->ts_task_id,
                                        'total_incentive' => $totalIncentive,
                                        'total_allowance' => $totalAllowances,
                                        'priority' => 1,
                                    ];
                                    $empApproval[] = $newArrayS;
                                }
                                break;
                            }
                        }
                        break;
                }
            }

            $getTotalDays = Timesheet::whereBetween('ts_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->where('ts_user_id', $user->id)
            ->groupBy('ts_date')
            ->get()
            ->count();

            //delete previous data if resubmitted
            Timesheet_detail::where('month_periode', $year . intval($month))->where('user_timesheet', $user->id)->whereNotIn('ts_status_id', [10, 15])->delete();

            // Create a DateTime object for the first day of the selected month
            $dateToCount = new DateTime("$year-$month-01");

            // Get the last day of the selected month
            $lastDay = $dateToCount->format('t');

            // Initialize a counter for weekdays
            $totalWeekdays = 0;

            // Loop through each day of the month and count weekdays
            for ($day = 1; $day <= $lastDay; $day++) {
                // Set the day of the month
                $dateToCount->setDate($year, $month, $day);

                // Check if the day is a weekday (Monday to Friday)
                if ($dateToCount->format('N') <= 5) {
                    $totalWeekdays++;
                }
            }
            $total_work_hours = 0;
            $totalHours = $totalWeekdays * 8;

            $getRestHour = Cutoffdate::find(5);
            $work_hours = 0;
            $start_time = PHP_INT_MAX;
            $end_time = 0;

            foreach ($tsOfTheMonth as $timesheet) {
                $current_start_time = strtotime($timesheet->ts_from_time);
                $current_end_time = strtotime($timesheet->ts_to_time);

                if ($current_start_time < $start_time) {
                    $start_time = $current_start_time;
                }

                if ($current_end_time > $end_time) {
                    $end_time = $current_end_time;
                }

                if ($end_time > $start_time) {
                    $time_diff_seconds = $end_time - $start_time;

                    // Subtract the rest hours if applicable
                    if ($time_diff_seconds > $getRestHour->amount) {
                        $time_diff_seconds -= $getRestHour->amount;
                    } else {
                        $time_diff_seconds = 0; // If rest time is more than work time, set it to 0
                    }

                    $time_diff_hours = gmdate('H', $time_diff_seconds);
                    $time_diff_minutes = substr(gmdate('i', $time_diff_seconds), 0, 2);
                    $total_work_hours += ($time_diff_hours + ($time_diff_minutes / 60));
                }

                // Reset the start and end times for the next day's calculation
                $start_time = PHP_INT_MAX;
                $end_time = 0;
            }

            // Calculate the total hours and minutes
            $totalHoursWithoutDays = intval($total_work_hours);
            $totalMinutes = ($total_work_hours - $totalHoursWithoutDays) * 60; // Extract minutes
            $percentage = (($totalHoursWithoutDays + $totalMinutes / 60) / $totalHours) * 100;
            if($percentage >= 100){
                $workHourFinal = "100%";
            } else {
                $workHourFinal = $percentage. "% ($totalHoursWithoutDays Hours)";
            }

            foreach ($empApproval as $test) {
                Timesheet_detail::updateOrCreate([
                    'user_id' => $user->id,
                    'month_periode' => $year . intval($month),
                    'RequestTo' => $test['name'],
                    'ts_task' => $test['task'],
                    'ts_location' => $test['location']
                ], [
                    'workhours' => $workHourFinal,
                    'ts_mandays' => $test['mandays'],
                    'activity' => 'Waiting for Approval',
                    'roleAs' => $test['role'],
                    'date_submitted' => date('Y-m-d'),
                    'ts_status_id' => 20,
                    'total_incentive' => $test['total_incentive'],
                    'total_allowance' => $test['total_allowance'],
                    'note' => '',
                    'ts_task_id' => $test['task_id'],
                    'user_timesheet' => $user->id,
                    'priority' => $test['priority']
                ]);
            }
            Timesheet_detail::where('RequestTo', $user->id)->where('month_periode', $year . intval($month))->where('user_timesheet', $user->id)->delete();
            // Update Timesheet records between the start and end dates
            Timesheet::whereBetween('ts_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->where('ts_user_id', $user->id)->orderBy('created_at', 'desc')->update(['ts_status_id' => '15']);

            // return response()->json($activities);
            return '1';
        } else {
            return '0';
        }

        // Rest of your code from the handle method...
    }
}
