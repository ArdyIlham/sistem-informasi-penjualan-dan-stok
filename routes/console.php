<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// SCHEDULER UNTUK STOCK ALERT
Schedule::command('stock:check-alert --level=warning --notify')
    ->hourly()
    ->between('8:00', '17:00')
    ->weekdays()
    ->appendOutputTo(storage_path('logs/stock-alerts.log'));

// Alternative: Cek 3x sehari
Schedule::command('stock:check-alert --level=critical --notify')
    ->dailyAt('09:00')
    ->appendOutputTo(storage_path('logs/stock-alerts.log'));

Schedule::command('stock:check-alert --level=warning')
    ->dailyAt('13:00')
    ->appendOutputTo(storage_path('logs/stock-alerts.log'));

Schedule::command('stock:check-alert --level=info')
    ->dailyAt('16:00')
    ->appendOutputTo(storage_path('logs/stock-alerts.log'));

// Cleanup log files older than 30 days
Schedule::command('log:clear --days=30')
    ->weekly()
    ->sundays()
    ->at('02:00');