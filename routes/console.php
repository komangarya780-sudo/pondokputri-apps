<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler: auto complete reservasi lewat check-out setiap hari 00:10
Schedule::command('reservasi:auto-complete')->dailyAt('00:10');
