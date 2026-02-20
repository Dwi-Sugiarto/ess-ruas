<?php

namespace App\Mail;

use App\Models\Medical_approval;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedicalRejected extends Mailable
{
    protected $employee;
    protected $formCreator;

    public function __construct(User $employee, Medical_approval $formCreator)
    {
        $this->employee = $employee;
        $this->formCreator = $formCreator;
    }

    public function build()
    {
        $subject = 'Medical Request Rejected : '. $this->formCreator->request->f_type;
        $link = env('URL_MAILER').'/medical-reimbursement/history';

        return $this->markdown('mailer.medical_rejected')
                    ->subject($subject)
                    ->to($this->employee->email)
                    ->with([
                        'name' => $this->employee->name,
                        'email' => $this->employee->email,
                        'formCreator' => $this->formCreator,
                        'link' => $link
                    ]);
    }
}
