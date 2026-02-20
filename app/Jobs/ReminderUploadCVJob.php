<?php

namespace App\Jobs;

use App\Mail\ReminderUploadCV;
use App\Mail\TimesheetReminderAllEmp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ReminderUploadCVJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $employee;

    public function __construct(User $employee)
    {
        $this->employee = $employee;
    }

    public function handle()
    {
        $notification = new ReminderUploadCV($this->employee);

        Mail::send($notification);
    }
}
