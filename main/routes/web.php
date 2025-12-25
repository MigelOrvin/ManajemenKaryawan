<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\GajiController;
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
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
Route::get('/login', [SimpleAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [SimpleAuthController::class, 'login'])->name('login.post');

// Protected routes
Route::middleware('auth.simple')->group(function() {
    Route::get('/gaji', [\App\Http\Controllers\GajiController::class, 'index'])->name('gaji.index');

    // API
    Route::get('/api/gaji/data', [\App\Http\Controllers\GajiController::class, 'getPayrollData']);
    Route::get('/api/gaji/draft', [\App\Http\Controllers\GajiController::class, 'getDraft']);
    Route::get('/api/gaji/kehadiran', [\App\Http\Controllers\GajiController::class, 'kehadiranRange']);
    Route::get('/api/gaji/check-overlap', [\App\Http\Controllers\GajiController::class, 'checkOverlap']);
    Route::get('/api/gaji/last-week', [\App\Http\Controllers\GajiController::class, 'lastAttendanceWeek']);
    Route::get('/api/gaji/rate-history', [\App\Http\Controllers\GajiController::class, 'getRateHistory']);
    Route::get('/api/gaji/export', [\App\Http\Controllers\GajiController::class, 'exportExcel'])->name('gaji.export');
    Route::post('/api/gaji/save-draft', [\App\Http\Controllers\GajiController::class, 'saveDraft']);
    Route::post('/api/gaji/pay', [\App\Http\Controllers\GajiController::class, 'pay']);
});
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

    // Dashboard - redirect to karyawan
    Route::get('/', function () {
        return redirect()->route('karyawan.info');
    })->name('dashboard');

    // Import Data (tersedia via halaman Absensi, tautan sidebar akan disembunyikan)
    Route::get('/import', [ImportController::class, 'form'])->name('import.form');

    // Halaman Absen

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'save'])->name('settings.save');


    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absen.index');
    Route::get('/absensi/summary', [AbsensiController::class, 'summary'])->name('absen.summary');
    Route::get('/absensi/grid', [AbsensiController::class, 'grid'])->name('absen.grid');
    Route::get('/absensi/export', [AbsensiController::class, 'export'])->name('absen.export');
    Route::get('/api/absensi/detail/{user_id}/{year}/{month}', [AbsensiController::class, 'detail'])->name('absen.detail');

    // Karyawan routes
    Route::get('/karyawan', [KaryawanController::class, 'info'])->name('karyawan.info');
    Route::post('/karyawan/lock', [KaryawanController::class, 'toggleLock'])->name('karyawan.toggleLock');

    // API Pinjaman
    Route::post('/api/pinjaman/add', [KaryawanController::class, 'addPinjaman'])->name('pinjaman.add');
    Route::post('/api/pinjaman/adjust', [KaryawanController::class, 'adjustPinjaman'])->name('pinjaman.adjust');
    
    // API Karyawan Stats
    Route::get('/api/karyawan/active-count', [KaryawanController::class, 'getActiveCount'])->name('karyawan.activeCount');


    Route::post('/absensi/import', [ImportController::class, 'store'])->name('import.store');
    Route::post('/absensi/import/resolve-conflicts', [ImportController::class, 'resolveConflicts'])->name('import.resolveConflicts');
    
    // Gaji
    Route::get('/gaji', [GajiController::class, 'index'])->name('gaji.index');
    
    // Settings (duplicate safeguard outside group removed)
});
