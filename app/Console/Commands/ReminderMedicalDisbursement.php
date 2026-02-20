<?php

namespace App\Console\Commands;

use App\Jobs\NotifyMedicalDisbursement;
use App\Models\Medical;
use App\Models\Medical_item;
use App\Models\Timesheet_approver;
use App\Models\User;
use Illuminate\Console\Command;

class ReminderMedicalDisbursement extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'medical:disbursement-reminder';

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
        $reviewer = Timesheet_approver::find(15);
        $employees = User::where('id', $reviewer->approver)->get();

        $getData = Medical_item::where('edited_by_finance', TRUE)
        ->whereYear('created_at', date('Y'))
        ->pluck('medical_id')->toArray();

        $countForms = Medical::whereIn('status_id', [29, 30])
        ->whereIn('id', $getData)
        ->whereYear('created_at', date('Y'))
        ->orderBy('f_id', 'desc')
        ->count();

        if($countForms > 0){
            foreach ($employees as $employee) {
                dispatch(new NotifyMedicalDisbursement($employee, $countForms));
            }
        }
    }
}
