<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('worldcup:sync --date=' . now()->format('Y-m-d'))->dailyAt('05:30');
Schedule::command('worldcup:calculate-points --date=' . now()->subDay()->format('Y-m-d'))->dailyAt('06:00');
Schedule::command('worldcup:sync --date=' . now()->subDay()->format('Y-m-d'))->dailyAt('23:00');