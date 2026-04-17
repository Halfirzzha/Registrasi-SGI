<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('horizon:snapshot')->everyFiveMinutes();

// Hapus activity log yang lebih dari 365 hari (dikonfigurasi di config/activitylog.php).
// Jalankan setiap hari dini hari agar tidak mengganggu jam kerja.
Schedule::command('activitylog:clean')->dailyAt('02:00');

// Prune stale Octane tables & expired cache (best-practice untuk Octane + Redis).
Schedule::command('cache:prune-stale-tags')->hourly();
