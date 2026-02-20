<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Schedule 'timesheet:send-reminder' command to run on days 1-10 at 2:34 AM
        foreach (range(1, 10) as $day) {
            $schedule->command('timesheet:send-reminder')
                ->monthlyOn($day, '06:00')
                ->timezone('Asia/Jakarta');
        }

        // Schedule 'timesheet:send-reminder-employee' command to run on days 1-7 at 2:34 AM
        foreach (range(1, 7) as $day) {
            $schedule->command('timesheet:send-reminder-employee')
                ->monthlyOn($day, '06:00')
                ->timezone('Asia/Jakarta');
        }

        // Schedule 'timesheet:auto-submit' command to run on days 1-5 at 2:34 AM
        foreach (range(1, 5) as $day) {
            $schedule->command('timesheet:auto-submit')
                ->monthlyOn($day, '06:00')
                ->timezone('Asia/Jakarta');
        }

        // Schedule 'resume:send-reminder-employee' command to run on days 1-3 at 2:34 AM
        foreach (range(1, 3) as $day) {
            $schedule->command('resume:send-reminder-employee')
                ->monthlyOn($day, '06:00')
                ->timezone('Asia/Jakarta');
        }

        // Schedule 'employment:check' command to run on days 1-5 at 2:34 AM
        foreach (range(1, 5) as $day) {
            $schedule->command('employment:check')
                ->monthlyOn($day, '06:00')
                ->timezone('Asia/Jakarta');
        }

        // Schedule 'reimburse:send-reminder-finance' command to run every day of the month at 2:34 AM
        $schedule->command('reimburse:send-reminder-finance')
            ->dailyAt('06:00')
            ->timezone('Asia/Jakarta');

        // Schedule 'reimburse:send-reminder-finance-manager' command to run every day of the month at 2:34 AM
        $schedule->command('reimburse:send-reminder-finance-manager')
            ->dailyAt('06:00')
            ->timezone('Asia/Jakarta');

        // Schedule 'attendance:post' command to run every day of the month at 2:34 AM
        $schedule->command('attendance:post')
            ->everyThreeHours()
            ->timezone('Asia/Jakarta');

        // Schedule 'leave:cut-leaves-based-on-holidays' command to run on days 29-31 at 2:34 AM
        foreach (range(29, 31) as $day) {
            $schedule->command('leave:cut-leaves-based-on-holidays')
                ->monthlyOn($day, '06:00')
                ->timezone('Asia/Jakarta');
        }

        // Schedule 'timesheet:fetch-holidays' command to run on days 1-10 at 2:34 AM in January only
        $schedule->command('timesheet:fetch-holidays')
            ->yearly()
            ->timezone('Asia/Jakarta');

        // Schedule 'reimburse:send-reminder-approval' command to run every day of the month at 2:34 AM
        $schedule->command('reimburse:send-reminder-approval')
            ->dailyAt('06:00')
            ->timezone('Asia/Jakarta');

        // Schedule 'project:send-reminder-assignment-request' command to run every day of the month at 2:34 AM
        $schedule->command('project:send-reminder-assignment-request')
            ->dailyAt('06:00')
            ->timezone('Asia/Jakarta');

        // Schedule 'leave:send-reminder-approval' command to run every day of the month at 2:34 AM
        $schedule->command('leave:send-reminder-approval')
            ->dailyAt('06:00')
            ->timezone('Asia/Jakarta');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
