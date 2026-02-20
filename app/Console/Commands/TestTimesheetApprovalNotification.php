<?php

namespace App\Console\Commands;

use App\Jobs\SendTimesheetApprovalNotification;
use App\Models\User;
use Illuminate\Console\Command;

class TestTimesheetApprovalNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:timesheet-approval {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a timesheet approval notification to a specified user email for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        // Find the user by email
        $user = User::where('email', $email)->first();

        if ($user) {
            // Dispatch the job
            SendTimesheetApprovalNotification::dispatch($user);
            $this->info("Notification job dispatched for user: {$user->email}");
        } else {
            $this->error("User with email {$email} not found.");
        }
    }
}
