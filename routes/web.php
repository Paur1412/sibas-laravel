<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\TransaksiController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Lihat Data Master (Bisa diakses Admin & Petugas)
    Route::get('/jenis-sampah', [JenisSampahController::class, 'index'])->name('sampah.index');
    Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');

    // Kelola Data Master (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/jenis-sampah', [JenisSampahController::class, 'store'])->name('sampah.store');
        Route::put('/jenis-sampah/{jenisSampah}', [JenisSampahController::class, 'update'])->name('sampah.update');
        Route::delete('/jenis-sampah/{jenisSampah}', [JenisSampahController::class, 'destroy'])->name('sampah.destroy');

        Route::post('/warga', [WargaController::class, 'store'])->name('warga.store');
        Route::put('/warga/{warga}', [WargaController::class, 'update'])->name('warga.update');
        Route::delete('/warga/{warga}', [WargaController::class, 'destroy'])->name('warga.destroy');
    });

    // Transaksi & Struk (Admin & Petugas)
    Route::get('/transaksi', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');

    // Laporan
    Route::get('/laporan', [TransaksiController::class, 'laporan'])->name('laporan.index');
});