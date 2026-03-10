<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        // Register custom Artisan commands here
        \App\Console\Commands\AbandonOldPendingRegistrations::class,
        \App\Console\Commands\SendAbandonedCheckoutReminders::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Schedule commands here
        $schedule->command('registrations:abandon')->hourly();

        // Send up to 2 abandoned-checkout reminder emails (runs every hour, sends at most 2 emails per registration ever)
        $schedule->command('registrations:send-reminders')->hourly();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
