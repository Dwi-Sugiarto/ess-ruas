<?php

namespace App\Console\Commands;

use App\Jobs\SendReimbursementReminderFinance;
use App\Models\Emp_medical_balance;
use App\Models\Reimbursement;
use App\Models\Reimbursement_approval;
use App\Models\User;
use App\Models\Users_detail;
use App\Models\Usr_role;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Mail;

class SendMedicalBalanceFinance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'medical:reminder-medical-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reminder Medical Balance by Finance';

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

        $users = Users_detail::where('status_active', 'Active')->get();

        $year = Carbon::now('Y');
        $med_balance = Emp_medical_balance::where('active_periode', $year)->get();
        foreach ($users as $user) {
            $activePeriod = Carbon::parse($user->hired_date);
            $today = Carbon::now();
            // Check if a year has passed
            if ($today->diffInYears($activePeriod) >= 1) {

                foreach ($med_balance as $mb) {
                    // Check if medical balance is 0
                    if ($mb->medical_balance == 0) {
                        // Send email
                        $this->sendEmail($user);
                    }
                }
            }
        }
        $this->info('Medical data generated and emails sent successfully.');
    }

    private function sendEmail($user)
    {
        // Logic to send email to $user->email
        // Example:
        Mail::raw('Your medical balance is 0.', function ($message) use ($user) {
            $message->to('dio@perdana.co.id')->subject('Medical Balance Alert');
        });
    }
}
