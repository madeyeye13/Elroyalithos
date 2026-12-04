<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('courses:update-exchange-rates')->daily();


// NOTE: This app uses the Laravel 11 structure (bootstrap/app.php), so schedules must be
// defined here. The schedule() method in app/Console/Kernel.php is NOT used.

// Abandoned-checkout reminders (only registrations from the last 3-24 hours are emailed)
Schedule::command('registrations:send-reminders')->hourly()->withoutOverlapping();

// Newsletter campaigns: checks every 15 minutes and sends each campaign's daily batch
// (the daily limit and send hour are respected, so running often never sends more per day)
Schedule::command('newsletter:send-batches')->everyFifteenMinutes()->withoutOverlapping(120);
