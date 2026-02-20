<?php

namespace App\Console\Commands;

use App\Jobs\SendTimesheetReminderJob;
use App\Models\Timesheet;
use App\Models\Users_detail;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendTimesheetEntryReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'timesheet:send-reminder-employee';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send timesheet entry reminders to employees';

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

        // Get the current date and determine the previous month without altering current date
        $currentDate = Carbon::now();
        $previousMonth = $currentDate->copy()->subMonth();
        $year = $previousMonth->year;
        $monthFormatted = $previousMonth->format('m');

        // Define the start and end dates for the previous month
        $startDate = Carbon::create($year, $monthFormatted, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Retrieve user IDs to be reminded
        $userIds = Users_detail::where('status_active', 'Active')
            ->groupBy('user_id')
            ->pluck('user_id');

        // Dispatch a job only for users without timesheets in the previous month
        foreach ($userIds as $userId) {
            $hasTimesheet = Timesheet::where('ts_user_id', $userId)
                ->whereBetween('ts_date', [$startDate, $endDate])
                ->exists();

            if (!$hasTimesheet) {
                SendTimesheetReminderJob::dispatch($userId, $year, $monthFormatted);
            }
        }

        // Log the success message
        $this->info('Timesheet entry reminders dispatched successfully.');

        return 0;
    }
}
