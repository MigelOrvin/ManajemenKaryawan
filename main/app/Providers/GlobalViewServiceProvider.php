<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GlobalViewServiceProvider extends ServiceProvider
{
    public function boot(): void
{
    try {
        $lastImport = DB::table('kehadiran_bulanan')->max('updated_at');
        $lastImportHuman = 'Belum Pernah';

        if ($lastImport) {
            $now = \Carbon\Carbon::now('Asia/Jakarta');
            $last = \Carbon\Carbon::parse($lastImport, 'Asia/Jakarta');

            // Pastikan waktu valid & tidak ke masa depan
            if ($last->greaterThan($now)) {
                $last = $now;
            }

            $diffMinutes = $last->diffInMinutes($now, false);
            $diffHours   = $last->diffInHours($now, false);
            $diffDays    = $last->diffInDays($now, false);

            // Gunakan nilai positif untuk tampilan
            $diffMinutes = floor(abs($diffMinutes));
            $diffHours   = floor(abs($diffHours));
            $diffDays    = floor(abs($diffDays));

            if ($diffMinutes < 60) {
                $lastImportHuman = $diffMinutes <= 1 ? '1 Menit Lalu' : "$diffMinutes Menit Lalu";
            } elseif ($diffHours < 24) {
                $lastImportHuman = $diffHours == 1 ? '1 Jam Lalu' : "$diffHours Jam Lalu";
            } elseif ($diffDays < 7) {
                $lastImportHuman = $diffDays == 1 ? '1 Hari Lalu' : "$diffDays Hari Lalu";
            } else {
                $lastImportHuman = $last->translatedFormat('d M Y');
            }
        }

        View::share('lastImportHuman', $lastImportHuman);
    } catch (\Throwable $e) {
        View::share('lastImportHuman', 'Belum Pernah');
    }
}

}
