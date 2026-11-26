<?php

use App\Http\Controllers\Admin\KelolaLaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/beranda');

// UC-01 Daftar Akun & UC-02 Login
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

    // UC-04 Melihat Riwayat Laporan & UC-05 Filter (User dan Admin)
    Route::get('/beranda', [LaporanController::class, 'index'])->name('beranda');
    // UC-06 Melihat Detail Laporan (User dan Admin)
    Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->whereNumber('laporan')->name('laporan.show');

    // UC-03 Membuat Laporan Barang Hilang (User)
    Route::middleware('peran:mahasiswa')->group(function () {
        Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{laporan}/terbit', [LaporanController::class, 'terbit'])->whereNumber('laporan')->name('laporan.terbit');
        Route::get('/riwayat-saya', [LaporanController::class, 'riwayatSaya'])->name('riwayat');
    });

    // UC-07 Mengelola Laporan Barang Hilang (Admin)
    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [KelolaLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}/ubah', [KelolaLaporanController::class, 'edit'])->name('laporan.edit');
        Route::put('/laporan/{laporan}', [KelolaLaporanController::class, 'update'])->name('laporan.update');
        Route::delete('/laporan/{laporan}', [KelolaLaporanController::class, 'destroy'])->name('laporan.destroy');
        Route::get('/log-moderasi', [KelolaLaporanController::class, 'log'])->name('log');
    });
});
