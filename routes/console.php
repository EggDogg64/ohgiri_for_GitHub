<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('daily:process')
    ->everyMinute()
    ->emailOutputOnFailure('admin@admin.com');

Schedule::command('odai:process')
    ->dailyAt('12:00')
    ->emailOutputOnFailure('admin@admin.com');

Schedule::call(function () {
    Cache::put('cron_heartbeat', now());
})->everyMinute();


Schedule::command('cron:check-heartbeat')
    ->everyFiveMinutes()
    ->emailOutputOnFailure('admin@admin.com');

///「cron メール通知は Scheduler ではなく Command 側で失敗を返す」