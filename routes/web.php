<?php

use App\Http\Controllers\BahanBakuController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'bahan-baku.index' : 'login'));

Route::redirect('/dashboard', '/bahan-baku')->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/bahan-baku', [BahanBakuController::class, 'index'])
        ->middleware('role:owner,admin_kasir,koki')
        ->name('bahan-baku.index');

    Route::middleware('role:admin_kasir')->group(function () {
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
