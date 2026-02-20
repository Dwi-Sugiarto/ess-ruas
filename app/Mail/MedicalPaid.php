<?php

namespace App\Mail;

use App\Models\Medical;
use App\Models\Reimbursement;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedicalPaid extends Mailable
{
    protected $employee;
    protected $formCreator;

    public function __construct(User $employee, Medical $formCreator)
    {
        $this->employee = $employee;
        $this->formCreator = $formCreator;
    }

    public function build()
    {
        $subject = 'Your Medical Request has been Paid : '. $this->formCreator->f_type;
        $link = env('URL_MAILER').'/medical-reimbursement/history';

        return $this->markdown('mailer.medical_paid')
                    ->subject($subject)
                    ->to($this->employee->email)
                    // ->cc($formattedCcEmails)
                    ->with([
                        'name' => $this->employee->name,
                        'email' => $this->employee->email,
                        'formCreator' => $this->formCreator,
                        'link' => $link
                    ]);
    }
}
