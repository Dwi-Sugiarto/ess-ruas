<?php

namespace App\Console\Commands;

use App\Jobs\AutoSubmitTimesheetJob;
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
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AutoSubmitTimesheet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'timesheet:auto-submit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Set the default time zone to Jakarta
        date_default_timezone_set("Asia/Jakarta");

        $getUserPref = UserPref::where('auto_submit', 1)->pluck('user_id');

        $users = User::whereIn('id', $getUserPref)->get();
        // Get the current date
        $currentDate = Carbon::now();

        // Calculate the previous month
        $previousMonth = $currentDate->subMonth();

        // Obtain the previous month and year separately
        $year = $previousMonth->year;
        $month = $previousMonth->month;

        // Convert the passed month to an integer
        $month = intval($month);

        foreach ($users as $user) {
            // Dispatch a job for each user
            $checkData = Timesheet_detail::where('month_periode', $year . intval($month))->where('user_timesheet', $user->id)->where('ts_status_id', 15)->count();
            if ($checkData < 1) {
                AutoSubmitTimesheetJob::dispatch($user);
            }
        }

        return 0;
    }
}
