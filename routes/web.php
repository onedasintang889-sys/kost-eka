<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// Belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---------- Semua role (owner, admin, viewer): hanya melihat ----------
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kamar', KamarController::class)->only(['index']);
    Route::resource('penghuni', PenghuniController::class)->only(['index']);
    Route::resource('pembayaran', PembayaranController::class)->only(['index']);
    Route::resource('pengeluaran', PengeluaranController::class)->only(['index']);

    Route::get('/pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])->name('pembayaran.kwitansi');
    Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/csv', [LaporanController::class, 'csv'])->name('laporan.csv');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan/password', [PengaturanController::class, 'gantiPassword'])->name('pengaturan.password');

    // ---------- Owner dan admin: boleh mengubah data ----------
    Route::middleware(RoleMiddleware::class.':owner,admin')->group(function () {
        Route::resource('kamar', KamarController::class)->parameters(['kamar' => 'kamar'])->except(['index', 'show']);

        Route::post('/penghuni/hapus-massal', [PenghuniController::class, 'hapusMassal'])->name('penghuni.hapus-massal');
        Route::get('/penghuni/{penghuni}/ktp', [PenghuniController::class, 'ktp'])->name('penghuni.ktp');
        Route::resource('penghuni', PenghuniController::class)->parameters(['penghuni' => 'penghuni'])->except(['index', 'show']);

        Route::get('/pembayaran/{pembayaran}/wa', [PembayaranController::class, 'wa'])->name('pembayaran.wa');
        Route::resource('pembayaran', PembayaranController::class)->parameters(['pembayaran' => 'pembayaran'])->except(['index', 'show']);

        Route::resource('pengeluaran', PengeluaranController::class)->parameters(['pengeluaran' => 'pengeluaran'])->except(['index', 'show']);

        Route::post('/tagihan/generate', [TagihanController::class, 'generate'])->name('tagihan.generate');
        Route::post('/tagihan/{penghuni}/buat', [TagihanController::class, 'buatSatu'])->name('tagihan.buat');
        Route::get('/tagihan/{penghuni}/wa', [TagihanController::class, 'wa'])->name('tagihan.wa');

        Route::post('/pengaturan/info', [PengaturanController::class, 'simpanInfo'])->name('pengaturan.info');
        Route::post('/pengaturan/backup', [PengaturanController::class, 'backupSekarang'])->name('pengaturan.backup');
        Route::post('/pengaturan/pulihkan', [PengaturanController::class, 'pulihkan'])->name('pengaturan.pulihkan');
        Route::get('/pengaturan/ekspor', [PengaturanController::class, 'ekspor'])->name('pengaturan.ekspor');
        Route::post('/pengaturan/impor', [PengaturanController::class, 'impor'])->name('pengaturan.impor');

        Route::get('/aktivitas', [ActivityController::class, 'index'])->name('activity.index');
    });

    // ---------- Owner saja ----------
    Route::middleware(RoleMiddleware::class.':owner')->group(function () {
        Route::resource('users', UserController::class)->parameters(['users' => 'user'])->except(['show']);
        Route::post('/pengaturan/reset', [PengaturanController::class, 'reset'])->name('pengaturan.reset');
    });
});
