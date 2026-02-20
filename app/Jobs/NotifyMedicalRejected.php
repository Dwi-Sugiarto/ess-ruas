<?php

namespace App\Jobs;

use App\Mail\ApprovalLeave;
use App\Mail\MedicalRejected;
use App\Mail\ReimbursementItemChangesbyFinance;
use App\Mail\ReimbursementPaid;
use App\Mail\ReimbursementPartiallyApproved;
use App\Mail\ReimbursementRejected;
use App\Models\Medical_approval;
use App\Models\Reimbursement;
use App\Models\Reimbursement_approval;
use App\Models\Reimbursement_item;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class NotifyMedicalRejected implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $employee;
    protected $formCreator;

    public function __construct(User $employee, Medical_approval $formCreator)
    {
        $this->employee = $employee;
        $this->formCreator = $formCreator;
    }

    public function handle()
    {
        $notification = new MedicalRejected($this->employee, $this->formCreator);

        Mail::send($notification);
    }
}
