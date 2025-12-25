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

REM === Cek dan install dependencies jika vendor belum ada ===
if not exist "%APP_DIR%\vendor" (
  echo.
  echo [INFO] Folder vendor tidak ditemukan. Menginstal dependencies dengan Composer...
  cd /d "%APP_DIR%"
  "%PHP_DIR%\php.exe" -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
  "%PHP_DIR%\php.exe" composer-setup.php
  "%PHP_DIR%\php.exe" -r "unlink('composer-setup.php');"
  "%PHP_DIR%\php.exe" composer.phar install
  echo [INFO] Instalasi dependencies selesai.
  echo.
)

REM === Setup .env file ===
if not exist "%APP_DIR%\.env" (
  echo [INFO] File .env tidak ditemukan. Membuat dari .env.example...
  if exist "%APP_DIR%\.env.example" (
    copy "%APP_DIR%\.env.example" "%APP_DIR%\.env"
  )
)

REM === Generate app key jika belum ada ===
cd /d "%APP_DIR%"
echo [INFO] Mengatur application key...
"%PHP_DIR%\php.exe" artisan key:generate --force

REM === Clear cache untuk menghindari 500 error ===
echo [INFO] Membersihkan cache...
"%PHP_DIR%\php.exe" artisan config:cache --force
"%PHP_DIR%\php.exe" artisan cache:clear --force
echo [INFO] Setup selesai.

echo Menjalankan server Laravel...
cd /d "%APP_DIR%"
start "" cmd /k "php artisan serve --host=127.0.0.1 --port=8000"

timeout /t 3 >nul
start "" http://127.0.0.1:8000

echo.
echo [INFO] Aplikasi berhasil dijalankan di http://127.0.0.1:8000
pause
