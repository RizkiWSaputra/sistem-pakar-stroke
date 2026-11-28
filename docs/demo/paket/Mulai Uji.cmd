@echo off
setlocal
cd /d "%~dp0"
set "PHP_CMD=php"
where php >nul 2>nul
if errorlevel 1 (
    set "PHP_CMD="
    for /d %%P in ("C:\laragon\bin\php\php-*") do if exist "%%P\php.exe" set "PHP_CMD=%%P\php.exe"
)
if not defined PHP_CMD (
    echo Buka Terminal Laragon dengan PHP 8.2 atau lebih baru, lalu jalankan file ini.
    pause
    exit /b 1
)
"%PHP_CMD%" -r "exit(PHP_VERSION_ID >= 80200 && extension_loaded('pdo_sqlite') && extension_loaded('mbstring') && extension_loaded('openssl') ? 0 : 1);"
if errorlevel 1 (
    echo Aktifkan PHP 8.2+ beserta pdo_sqlite, mbstring, dan openssl, lalu coba lagi.
    pause
    exit /b 1
)
set "APP_ENV=local"
set "APP_DEBUG=false"
set "APP_URL=http://127.0.0.1:8017"
set "DB_CONNECTION=sqlite"
set "DB_URL="
set "DB_DATABASE=%CD%\database\demo-dosen.sqlite"
set "SESSION_DRIVER=database"
set "SESSION_COOKIE=stroke_uji_dosen"
set "CACHE_STORE=database"
set "MAIL_MAILER=log"
"%PHP_CMD%" siapkan-demo.php
if errorlevel 1 (
    pause
    exit /b 1
)
echo.
echo Buka http://127.0.0.1:8017/login setelah server siap. Tekan Ctrl+C untuk berhenti.
"%PHP_CMD%" artisan serve --host=127.0.0.1 --port=8017 --tries=1 --no-reload
if errorlevel 1 pause
