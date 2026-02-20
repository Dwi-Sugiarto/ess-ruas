<?php

namespace App\Console\Commands;

use App\Jobs\NotifyMedicalReview;
use App\Models\Medical;
use App\Models\Medical_item;
use App\Models\Timesheet_approver;
use App\Models\User;
use Illuminate\Console\Command;

class ReminderMedicalReview extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'medical:review-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $reviewer = Timesheet_approver::find(99);
        $employees = User::where('id', $reviewer->approver)->get();

        $countForms = Medical::whereIn('status_id', [20])
        ->whereYear('created_at', date('Y'))
        ->orderBy('f_id', 'desc')
        ->count();

        if($countForms > 0){
            foreach ($employees as $employee) {
                dispatch(new NotifyMedicalReview($employee, $countForms));
            }
        }
    }
}
