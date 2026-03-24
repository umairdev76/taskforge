<?php

use App\Jobs\SendOverdueTaskNotifications;
// use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
app()->afterResolving(Schedule::class, function (Schedule $schedule): void {
    $schedule->job(new SendOverdueTaskNotifications)->daily();
});
Schedule::command('app:terminated-overdue-projects')->everyMinute();
