<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalTimesheet extends Mailable
{
    use Queueable, SerializesModels;

    protected $employee;
    protected $monthPeriods;

    /**
     * Create a new message instance.
     *
     * @param User $employee
     * @param array $monthPeriods
     */
    public function __construct(User $employee, $monthPeriods)
    {
        $this->employee = $employee;
        $this->monthPeriods = $monthPeriods;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $data = [
            'name' => $this->employee->name,
            'email' => $this->employee->email,
            'link' => env('URL_MAILER') . '/approval/timesheet/p',
            'monthPeriods' => $this->monthPeriods,
        ];

        return $this->markdown('mailer.timesheetapproval', $data)
            ->subject('Timesheet Approval Reminder');
    }
}
