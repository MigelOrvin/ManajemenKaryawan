@echo off
title Manajemen Karyawan App
echo Starting Manajemen Karyawan Application...
echo.

:: pindah ke folder Laravel kamu
cd /d "%~dp0main"

:: kalau kamu pakai PHP portable di runtime\php, aktifkan baris di bawah dan sesuaikan
:: set PATH=%~dp0runtime\php;%PATH%

:: jalankan Laravel di background
start "" cmd /c "php artisan serve --host=127.0.0.1 --port=8000"

:: tunggu 3 detik biar server siap
timeout /t 3 >nul

:: buka browser otomatis
start "" http://localhost:8000

echo Application started successfully!
pause
