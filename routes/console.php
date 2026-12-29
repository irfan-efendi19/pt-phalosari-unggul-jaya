<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sinkronisasi berkas media tertunda dari disk lokal (media_pending) ke RustFS S3 setiap menit.
Schedule::command('media:sync-pending')->everyMinute()->withoutOverlapping(10);
