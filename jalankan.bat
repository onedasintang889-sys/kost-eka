@echo off
setlocal
title Kost Eka
cd /d "%~dp0"

rem ==== Pilih PHP: pakai PHP portable di folder php\, kalau tidak ada pakai php dari PATH ====
set "PHP=%~dp0php\php.exe"
if not exist "%PHP%" (
    where php >nul 2>nul || (
        echo [GAGAL] PHP tidak ditemukan.
        echo Letakkan PHP portable di folder "php\" atau install PHP 8.2+.
        pause
        exit /b 1
    )
    set "PHP=php"
)

if not exist "vendor\autoload.php" (
    echo [GAGAL] Folder vendor tidak ada. Jalankan "composer install" terlebih dahulu.
    pause
    exit /b 1
)

rem ==== Persiapan pertama kali ====
if not exist ".env" (
    copy /y ".env.example" ".env" >nul
    "%PHP%" artisan key:generate --force
)

if not exist "database\database.sqlite" (
    echo Membuat database baru...
    type nul > "database\database.sqlite"
    "%PHP%" artisan migrate --seed --force || goto gagal
) else (
    "%PHP%" artisan migrate --force || goto gagal
)

rem ==== Jalankan server dan buka browser ====
echo.
echo  ==================================================
echo    Kost Eka berjalan di  http://127.0.0.1:8000
echo    Login awal: admin / admin123
echo    Tutup jendela ini untuk mematikan aplikasi.
echo  ==================================================
echo.
start "" "http://127.0.0.1:8000"
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
goto :eof

:gagal
echo [GAGAL] Migrasi database gagal. Lihat pesan error di atas.
pause
exit /b 1
