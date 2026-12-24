<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

\Illuminate\Support\Facades\Schedule::call(function () {
    \App\Models\Payment::where('tipe_pembayaran', 'registrasi')
        ->whereIn('status_transaksi', ['pending', 'settlement'])
        ->where('created_at', '>', now()->subDays(3))
        ->each(fn ($p) => app(\App\Services\PembayaranService::class)->sinkron($p));
})->everyTenMinutes();
