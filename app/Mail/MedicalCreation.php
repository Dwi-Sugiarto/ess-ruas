<?php

namespace App\Mail;

use App\Models\Medical;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MedicalCreation extends Mailable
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
        $subject = 'Approval Request for Medical : '. $this->formCreator->f_type;
        $link = env('URL_MAILER').'/medical-reimbursement/manage/view/' . $this->formCreator->id;

        return $this->markdown('mailer.medical_approval')
                    ->subject($subject)
                    ->to($this->employee->email)
                    ->with([
                        'name' => $this->employee->name,
                        'email' => $this->employee->email,
                        'formCreator' => $this->formCreator,
                        'userName' => $this->formCreator->user->name,
                        'link' => $link
                    ]);
    }
}
