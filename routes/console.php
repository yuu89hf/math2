<?php

use App\Models\MathSession;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily cleanup command for math sessions database
Artisan::command('math:prune-sessions', function () {
    $deletedGuest = MathSession::whereNull('user_id')
        ->where('completed_at', '<', now()->subDays(7))
        ->delete();

    $deletedOld = MathSession::where('completed_at', '<', now()->subDays(30))
        ->delete();

    $this->info("Pembersihan harian selesai: $deletedGuest sesi guest tua dan $deletedOld sesi lampau dihapus.");
})->purpose('Bersihkan otomatis data sesi pembagian tua di database');

// Schedule daily automated pruning
Schedule::command('math:prune-sessions')->daily();
