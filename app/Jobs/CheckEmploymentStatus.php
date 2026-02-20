<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmploymentStatusNotification;
use App\Models\Timesheet_approver;
use App\Models\Users_detail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckEmploymentStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $statuses;

    public function __construct(array $statuses)
    {
        $this->statuses = $statuses;
    }

    public function handle()
    {
        date_default_timezone_set("Asia/Jakarta");
        $userIncluded = [];
        $validateUser = Users_detail::whereNotNull('hired_date')
            ->whereIn('employee_status', $this->statuses)
            ->where('status_active', 'Active')
            ->orderBy('employee_status', 'asc')
            ->get();

        foreach($validateUser as $checkUser){
            $endDate = Carbon::parse($checkUser->resignation_date);
            $hiredDate = Carbon::parse($checkUser->hired_date);

             // Customize this logic based on your requirements
            $contract = $endDate->subDays(14); // 14 days before contract end
            $probation = $hiredDate->addMonths(2); // 2 months after the probation

            if($checkUser->employee_status == 'MT' && now()->isAfter($probation) || $checkUser->employee_status == 'Probation' && now()->isAfter($probation)){
                $userIncluded[] = $checkUser->user_id;
            }

            if ($checkUser->resignation_date && $checkUser->employee_status == 'Freelance' && now()->isAfter($contract))
            {
                $userIncluded[] = $checkUser->user_id;
            }

        }
        // Fetch users with details
        $users = User::with(['users_detail' => function($query) {
            $query->where('status_active', 'Active')
                  ->where(function($query) {
                      $query->whereNull('resignation_date')
                            ->orWhere('resignation_date', '-')
                            ->orWhereNotIn(DB::raw('STR_TO_DATE(resignation_date, "%Y-%m-%d")'), function ($subQuery) {
                                $subQuery->select(DB::raw('NULL'));
                            });
                  });
        }])
        ->whereIn('id', $userIncluded)
        ->orderBy('id')
        ->take(20)
        ->get();

        // Send email notification for each user
        $recipients = ['bs@perdana.co.id'];
        if($users->isNotEmpty()) {
            Mail::to('hrd@perdana.co.id')->cc($recipients)->send(new EmploymentStatusNotification($users));
        }
    }
}
