<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\MasukController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('masuk', [MasukController::class, 'create'])->name('login');
    Route::post('masuk', [MasukController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('keluar', [MasukController::class, 'destroy'])->name('logout');

    Route::controller(BarangController::class)->group(function () {
        Route::get('/', 'index')->name('dashboard');
        Route::get('rekap.csv', 'csv')->name('barang.csv');
        Route::get('label', 'label')->name('barang.label');

        Route::get('barang/baru', 'create')->name('barang.create');
        Route::post('barang', 'store')->name('barang.store');
        Route::get('barang/{barang}', 'show')->name('barang.show');
        Route::get('barang/{barang}/foto', 'foto')->name('barang.foto')->withTrashed();
        Route::get('barang/{barang}/ubah', 'edit')->name('barang.edit');
        Route::put('barang/{barang}', 'update')->name('barang.update');
        Route::patch('barang/{barang}/kondisi', 'kondisi')->name('barang.kondisi');
        Route::delete('barang/{barang}', 'destroy')->name('barang.destroy');
        Route::post('barang/{barang}/pulihkan', 'restore')->name('barang.restore')->withTrashed();
    });
});
