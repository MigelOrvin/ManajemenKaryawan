<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AbsensiController;
// Route::get('/', fn() => redirect()->route('import.form')); // optional: root -> form

// Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
// Route::get('/', function () {
//     return view('welcome');
// });



// Route::view('/reports', 'pages.reports')->name('reports');
// Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
// Route::view('/', 'pages.dashboard')->name('dashboard');
// Route::get('/import', [ImportController::class, 'form'])->name('import.form');
// Route::post('/import', [ImportController::class, 'store'])->name('import.store');




// Route::view('/import', 'pages.import')->name('import.form');


// Absen routes: GET for viewing / filtering, POST for form actions (placeholder)

// Route::post('/absen', [AbsensiController::class, 'store'])->name('absen.store');


use App\Http\Controllers\SimpleAuthController;
use App\Http\Middleware\SimpleAuth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
Route::get('/login', [SimpleAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [SimpleAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [SimpleAuthController::class, 'logout'])->name('logout');

Route::get('/api/last-import', function () {
    $lastImport = DB::table('kehadiran_bulanan')->max('updated_at');
    if (!$lastImport) return response()->json(['label' => 'Belum Pernah']);

    $now = Carbon::now('Asia/Jakarta');
    $last = Carbon::parse($lastImport, 'Asia/Jakarta');
    if ($last->greaterThan($now)) $last = $now;

    $diffMin = floor(abs($now->diffInMinutes($last, false)));
    $diffHr  = floor(abs($now->diffInHours($last, false)));
    $diffDay = floor(abs($now->diffInDays($last, false)));

    if ($diffMin < 60) {
        $label = $diffMin <= 1 ? '1 Menit Lalu' : "$diffMin Menit Lalu";
    } elseif ($diffHr < 24) {
        $label = $diffHr == 1 ? '1 Jam Lalu' : "$diffHr Jam Lalu";
    } elseif ($diffDay < 7) {
        $label = $diffDay == 1 ? '1 Hari Lalu' : "$diffDay Hari Lalu";
    } else {
        $label = $last->translatedFormat('d M Y');
    }

    return response()->json(['label' => $label]);
});

// Atau langsung kelas middleware:
Route::middleware(SimpleAuth::class)->group(function () {

    // Dashboard utama setelah login
    Route::view('/', 'pages.dashboard')->name('dashboard');

    // Import Data
    Route::get('/import', [ImportController::class, 'form'])->name('import.form');

    // Halaman Absen

    // Halaman Reports
    Route::view('/reports', 'pages.reports')->name('reports');


    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absen.index');
    Route::get('/absensi/summary', [AbsensiController::class, 'summary'])->name('absen.summary');
    Route::get('/absensi/grid', [AbsensiController::class, 'grid'])->name('absen.grid');

    Route::post('/absensi/import', [ImportController::class, 'store'])->name('import.store');

    // Laporan
    Route::view('/reports', 'pages.reports')->name('reports');
});
