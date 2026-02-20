<?php

namespace App\Console\Commands;

use App\Jobs\SendTimesheetApprovalNotification;
use App\Mail\ApprovalTimesheet;
use App\Models\Notification_alert;
use App\Models\Timesheet_approver;
use App\Models\Timesheet_detail;
use App\Models\User;
use App\Models\Usr_role;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Mail;

class SendTimesheetApprovalReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'timesheet:send-reminder';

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
        date_default_timezone_set("Asia/Jakarta"); // Consider setting timezone globally in config/app.php

        // Fetching the current date and four months ago date
        $now = Carbon::now();
        $fourMonthsAgo = $now->copy()->subMonths(4);

        // Get all director's IDs
        $directorIds = Timesheet_approver::where('group_id', 1)->pluck('approver')->toArray();

        // Validate timesheets for director approval with status 30 only
        $validatedUsers = Timesheet_detail::select('user_timesheet')
            ->whereBetween('created_at', [$fourMonthsAgo->startOfMonth(), $now->endOfMonth()])
            ->whereIn('RequestTo', $directorIds)
            ->whereNotIn('ts_status_id', [10, 15])
            ->groupBy('user_timesheet', 'month_periode')
            ->havingRaw('COUNT(*) = SUM(CASE WHEN ts_status_id = 30 THEN 1 ELSE 0 END)')
            ->pluck('user_timesheet')
            ->toArray();

        // Find director approvals pending notifications
        $pendingDirectorApprovals = Timesheet_detail::whereBetween('created_at', [$fourMonthsAgo->startOfMonth(), $now->endOfMonth()])
            ->where('ts_status_id', 20)
            ->whereIn('user_timesheet', $validatedUsers)
            ->whereIn('RequestTo', $directorIds)
            ->groupBy('RequestTo')
            ->pluck('RequestTo')
            ->toArray();

        // Fetch users with pending director approvals and send notifications
        $directorUsers = User::whereIn('id', $pendingDirectorApprovals)->get();

        foreach ($directorUsers as $user) {
            dispatch(new SendTimesheetApprovalNotification($user));
        }

        // Else condition for non-director approvals
        $nonDirectorPendingApprovals = Timesheet_detail::whereBetween('created_at', [$fourMonthsAgo->startOfMonth(), $now->endOfMonth()])
            ->where('ts_status_id', 20)
            ->whereNotIn('RequestTo', $directorIds)
            ->groupBy('RequestTo')
            ->pluck('RequestTo')
            ->toArray();

        // Fetch users with pending non-director approvals and send notifications
        $nonDirectorUsers = User::whereIn('id', $nonDirectorPendingApprovals)->get();

        foreach ($nonDirectorUsers as $user) {
            dispatch(new SendTimesheetApprovalNotification($user));
        }

        $this->info('Timesheet data processing jobs dispatched for directors and non-directors!');
    }

    public function schedule(Schedule $schedule)
    {
        //
    }
}
