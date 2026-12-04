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

// Newsletter campaigns: send each campaign's daily batch (respects daily limit and send hour)
Schedule::command('newsletter:send-batches')->hourly()->withoutOverlapping(120);
