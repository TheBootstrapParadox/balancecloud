<?php

namespace App\Console;

use App\Jobs\ProcessCurrentBalancesJob;
use App\Jobs\ProcessRecurringTransactionsJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->job(new ProcessCurrentBalancesJob, 'default')
                 ->everyFiveMinutes()
                 ->withoutOverlapping();
        $schedule->job(new ProcessRecurringTransactionsJob, 'default')
                 ->everyFiveMinutes()
                 ->withoutOverlapping();
        $schedule->command('recurring-transactions:process')
                 ->everyFiveMinutes()
                 ->withoutOverlapping();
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
