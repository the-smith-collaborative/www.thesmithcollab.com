<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pull replies from hello@ into the staff inbox. On Hostinger, a cron job runs `php artisan schedule:run` every minute.
Schedule::command('admin:sync-mail')->everyFiveMinutes()->withoutOverlapping();

Schedule::command('admin:notify-intake')->everyMinute()->withoutOverlapping();
