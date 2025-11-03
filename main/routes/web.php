<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\AbsensiController;
// Route::get('/', fn() => redirect()->route('import.form')); // optional: root -> form
Route::get('/import', [ImportController::class, 'form'])->name('import.form');
Route::post('/import', [ImportController::class, 'store'])->name('import.store');
// Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
// Route::get('/', function () {
//     return view('welcome');
// });



// simple page views
Route::view('/', 'pages.dashboard')->name('dashboard');
// Route::view('/import', 'pages.import')->name('import.form');
Route::view('/reports', 'pages.reports')->name('reports');

// Absen routes: GET for viewing / filtering, POST for form actions (placeholder)
Route::get('/absen', [AbsensiController::class, 'index'])->name('absen.index');
// Route::post('/absen', [AbsensiController::class, 'store'])->name('absen.store');