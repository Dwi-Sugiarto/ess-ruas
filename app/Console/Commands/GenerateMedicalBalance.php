<?php

namespace App\Console\Commands;

use App\Models\Emp_medical_balance;
use App\Models\Notification_alert;
use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GenerateMedicalBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:employees-medical-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate medical balance // running tiap 1 jan';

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
        date_default_timezone_set("Asia/Jakarta");
        $currentYear = date('Y'); // Mendapatkan tahun saat ini
        $previousYear = $currentYear - 1; // Mendapatkan tahun sebelumnya

        $balance = Emp_medical_balance::whereYear('active_periode', $previousYear)
            ->whereNotIn('user_id', function ($query) use ($currentYear) {
                $query->select('user_id')
                ->from('emp_medical_balance')
                ->whereYear('active_periode', $currentYear);
            })
            ->get();

// dd($balance);
        foreach ($balance as $med_balance) {
            $newMedicalData = new Emp_medical_balance();
            $newMedicalData->user_id = $med_balance->user_id;
            $newMedicalData->medical_balance = $med_balance->medical_balance;
            $newMedicalData->medical_deducted = 0;
            $newMedicalData->medical_remaining = $med_balance->medical_balance;
            $newMedicalData->active_periode = $currentYear . '-01-01'; // Mulai tahun ini
            $newMedicalData->expiration = $currentYear . '-12-31'; // Akhir tahun ini
            $newMedicalData->save();
        }
       

        $this->info('Medical data generated successfully for all users.');
    }
}
