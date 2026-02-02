<?php

namespace App\Console;

use App\Jobs\FreeTrial;
use App\Jobs\UpdateAnnouncementStatus;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('app:announcement-a-ctivate')->everyMinute();
        $schedule->command('app:announcement-finish')->everyMinute();

        $schedule->job(new FreeTrial)
         ->everyMinute()
         ->withoutOverlapping();
    /*     $schedule->job(new UpdateAnnouncementStatus)
             ->everyMinute()
             ->withoutOverlapping(); */
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
