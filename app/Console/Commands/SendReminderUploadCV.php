<?php

namespace App\Console\Commands;

use App\Jobs\ReminderUploadCVJob;
use App\Jobs\SendTimesheetReminderJob;
use App\Models\Employees_resume;
use App\Models\User;
use App\Models\Users_detail;
use App\Models\Usr_role;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendReminderUploadCV extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'resume:send-reminder-employee';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send resume upload reminders to employees';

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
        $getPositionConsultant = Usr_role::where('role_name', 'consultant')->pluck('user_id')->toArray();
        // Retrieve user IDs to be reminded
        $employees = User::whereIn('id', $getPositionConsultant)->get();

        // Dispatch a job for each user to be reminded
        foreach ($employees as $employee) {
            $checkData = Employees_resume::where('user_id', $employee->id)->count();
            if ($checkData < 1) {
                dispatch(new ReminderUploadCVJob($employee));
            }
        }

        $this->info('Resume upload reminders dispatched successfully.');

        return 0;
    }
}
