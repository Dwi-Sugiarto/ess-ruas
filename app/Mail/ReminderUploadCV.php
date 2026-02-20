<?php

namespace App\Mail;

use App\Models\Leave_request;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReminderUploadCV extends Mailable
{
    protected $employee;

    public function __construct(User $employee)
    {
        $this->employee = $employee;
    }

    public function build()
    {
        $subject = 'Kindly Reminder to Upload Your Resume in ESS, Use the template below attached file!';
        $link = env('URL_MAILER').'/myprofile';

        $documentPath = public_path('template_cv.docx');
        $this->attach($documentPath, [
            'as' => "Template CV Perdana Consulting 2024.docx"
        ]);

        return $this->markdown('mailer.reminder_upload_cv')
                    ->subject($subject)
                    ->to($this->employee->email)
                    ->with([
                        'name' => $this->employee->name,
                        'email' => $this->employee->email,
                        'link' => $link
                    ]);
    }
}
