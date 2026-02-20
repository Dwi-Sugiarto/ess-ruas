<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\CheckEmploymentStatus;
use App\Models\User;
use App\Models\Users_detail;
use Carbon\Carbon;

class DispatchEmploymentStatusCheck extends Command
{
    protected $signature = 'employment:check';
    protected $description = 'Dispatch the CheckEmploymentStatus job';

    public function handle()
    {
        date_default_timezone_set("Asia/Jakarta");

        if (now()->day == 1) {
            $statuses = ['MT', 'Probation', 'Contract'];
            $this->info('Dispatching CheckEmploymentStatus job for ' . implode(', ', $statuses) . '...');
            dispatch(new CheckEmploymentStatus($statuses));
        }

        $this->info('Dispatching CheckEmploymentStatus job for Freelancer...');
        $status = ['Freelance'];
        dispatch(new CheckEmploymentStatus($status));
        $this->info('CheckEmploymentStatus job dispatched successfully!');
    }
}
