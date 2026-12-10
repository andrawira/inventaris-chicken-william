<?php

use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RiwayatTransaksiController;
use App\Http\Controllers\TransaksiPersediaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:owner,admin_kasir'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
    Route::patch('/menu/{menu}/status', [MenuController::class, 'updateAvailability'])->name('menu.status');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:owner,admin_kasir,koki')
        ->name('dashboard');

    Route::get('/bahan-baku', [BahanBakuController::class, 'index'])
        ->middleware('role:owner,admin_kasir,koki')
        ->name('bahan-baku.index');

    Route::get('/riwayat-transaksi', [RiwayatTransaksiController::class, 'index'])
        ->middleware('role:owner,admin_kasir')
        ->name('riwayat-transaksi.index');

    Route::middleware('role:admin_kasir')->group(function () {
        Route::get('/transaksi-persediaan', [TransaksiPersediaanController::class, 'index'])
            ->name('transaksi-persediaan.index');
        Route::post('/transaksi-persediaan/masuk', [TransaksiPersediaanController::class, 'storeMasuk'])
            ->name('transaksi-persediaan.masuk');
        Route::post('/transaksi-persediaan/keluar', [TransaksiPersediaanController::class, 'storeKeluar'])
            ->name('transaksi-persediaan.keluar');

        Route::get('/bahan-baku/tambah', [BahanBakuController::class, 'create'])->name('bahan-baku.create');
        Route::post('/bahan-baku', [BahanBakuController::class, 'store'])->name('bahan-baku.store');
        Route::get('/bahan-baku/{bahanBaku}/ubah', [BahanBakuController::class, 'edit'])->name('bahan-baku.edit');
        Route::put('/bahan-baku/{bahanBaku}', [BahanBakuController::class, 'update'])->name('bahan-baku.update');
        Route::delete('/bahan-baku/{bahanBaku}', [BahanBakuController::class, 'destroy'])->name('bahan-baku.destroy');
    });

    Route::patch('/bahan-baku/{bahanBaku}/batas-minimum', [BahanBakuController::class, 'updateMinimum'])
        ->middleware('role:owner')
        ->name('bahan-baku.update-minimum');
});

require __DIR__.'/auth.php';
