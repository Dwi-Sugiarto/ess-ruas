<?php

namespace App\Jobs;

use App\Mail\ApprovalTimesheet;
use App\Models\Timesheet_detail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTimesheetApprovalNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new job instance.
     *
     * @param User $user
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        date_default_timezone_set("Asia/Jakarta");

        // Define start and end dates for the query range
        $endDate = Carbon::now()->endOfMonth();
        $startDate = $endDate->copy()->subMonths(2)->startOfMonth();

        // Fetch unique months within the period where status is 20
        $monthPeriods = Timesheet_detail::selectRaw("DATE_FORMAT(created_at, '%Y%m') as month_periode")
            ->where('ts_status_id', 20)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('RequestTo', $this->user->id)
            ->distinct()
            ->pluck('month_periode');

        // Trigger the mailer with the retrieved data
        Mail::to($this->user->email)->send(new ApprovalTimesheet($this->user, $monthPeriods));
    }
}
