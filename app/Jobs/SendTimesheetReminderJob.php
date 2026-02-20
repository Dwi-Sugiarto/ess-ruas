<?php

namespace App\Jobs;

use App\Mail\TimesheetReminderAllEmp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTimesheetReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;
    protected $year;
    protected $previousMonth;

    /**
     * Create a new job instance.
     *
     * @param int $userId
     * @param int $year
     * @param int $previousMonth
     * @return void
     */
    public function __construct($userId, $year, $previousMonth)
    {
        $this->userId = $userId;
        $this->year = $year;
        $this->previousMonth = $previousMonth;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Retrieve the user
        $employee = User::find($this->userId);

        if ($employee) {
            // Create the notification with the employee, year, and previous month
            $notification = new TimesheetReminderAllEmp($employee, $this->year, $this->previousMonth);

            // Send the email using the Mailable class directly
            try {
                Mail::to($employee->email)->send($notification);
            } catch (\Exception $e) {
                \Log::error('Error sending email: ' . $e->getMessage());
            }
        }
    }
}
