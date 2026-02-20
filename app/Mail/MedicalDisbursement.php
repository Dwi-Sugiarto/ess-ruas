<?php

namespace App\Mail;

use App\Models\Leave_request;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedicalDisbursement extends Mailable
{
    protected $employee;
    protected $formCreator;

    public function __construct(User $employee, String $formCreator)
    {
        $this->employee = $employee;
        $this->formCreator = $formCreator;
    }

    public function build()
    {
        $subject = "Medical Payment Pending : " . $this->formCreator . ' items';
        $link = env('URL_MAILER').'/medical-reimbursement/manage-request';

        return $this->markdown('mailer.disburse_request')
                    ->subject($subject)
                    ->to($this->employee->email)
                    // ->cc('admin@perdana.co.id')
                    ->with([
                        'name' => $this->employee->name,
                        'email' => $this->employee->email,
                        'formCreator' => $this->formCreator,
                        'link' => $link
                    ]);
    }
}
