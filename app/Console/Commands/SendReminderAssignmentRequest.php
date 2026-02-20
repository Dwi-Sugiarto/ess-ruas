<?php

namespace App\Console\Commands;

use App\Jobs\ReminderApprovalDirectorReimbursement;
use App\Jobs\ReminderApprovalReimbursement;
use App\Jobs\ReminderJobsAssignmentRequest;
use App\Jobs\SendReimbursementReminderFinance;
use App\Models\Reimbursement;
use App\Models\Reimbursement_approval;
use App\Models\Requested_assignment;
use App\Models\Timesheet_approver;
use App\Models\User;
use App\Models\Users_detail;
use App\Models\Usr_role;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendReminderAssignmentRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'project:send-reminder-assignment-request';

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
        // Retrieve users based on the IDs
        $projectController = User::whereIn('id', ['sundari'])->get();

        foreach ($projectController as $pc) {
            // Count the number of forms pending approval for each employee
            $checkFormsDir = Requested_assignment::where('status', 0)
                ->count();

            // Dispatch a reminder if there are pending forms for approval
            if ($checkFormsDir > 0) {
                dispatch(new ReminderJobsAssignmentRequest($pc, $checkFormsDir));
            }
        }
    }

    public function schedule(Schedule $schedule)
    {
        //
    }
}
