@echo off
title Manajemen Karyawan App (Portable)
echo Starting Manajemen Karyawan Application...
echo.

REM === Lokasi utama ===
set "ROOT=%~dp0"
set "PHP_DIR=%ROOT%runtime\php"
set "APP_DIR=%ROOT%main"

REM === Tambahkan PHP portable ke PATH ===
set "PATH=%PHP_DIR%;%PATH%"
set "PHPRC=%PHP_DIR%"

REM === Cek keberadaan PHP ===
if not exist "%PHP_DIR%\php.exe" (
  echo [ERROR] php.exe tidak ditemukan di: %PHP_DIR%
  pause
  exit /b
)

REM === Cek keberadaan project Laravel ===
if not exist "%APP_DIR%\artisan" (
  echo [ERROR] File artisan tidak ditemukan di: %APP_DIR%
  pause
  exit /b
)

echo Menjalankan PHP portable...
"%PHP_DIR%\php.exe" -v
if errorlevel 1 (
  echo [ERROR] PHP gagal dijalankan.
  pause
  exit /b
)

echo Menjalankan server Laravel...
cd /d "%APP_DIR%"
start "" cmd /k "php artisan serve --host=127.0.0.1 --port=8000"

timeout /t 3 >nul
start "" http://127.0.0.1:8000

echo.
echo [INFO] Aplikasi berhasil dijalankan di http://127.0.0.1:8000
pause
