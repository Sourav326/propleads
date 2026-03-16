<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Process drip campaigns every hour
Schedule::command('campaigns:process-drips')->hourly();

// Send visit reminders every 15 minutes
Schedule::command('visits:send-reminders')->everyFifteenMinutes();

// Score leads daily at 2 AM
Schedule::command('leads:score')->dailyAt('02:00');

// Clean up old logs daily at 3 AM
Schedule::command('model:prune')->dailyAt('03:00');