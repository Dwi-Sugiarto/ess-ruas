<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmploymentStatusNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function build()
    {
        return $this->markdown('mailer.employment_status')
            ->subject('Employment Status Notification');
    }
}
