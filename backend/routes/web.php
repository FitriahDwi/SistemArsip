<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermohonanController;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\Admin\BerkasController;
use App\Http\Controllers\Admin\PenyimpananController;


/*
|--------------------------------------------------------------------------
| LANDING (sementara, tanpa auth)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN VIEW (FOCUS VIEW ONLY - TANPA AUTH)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/cek-permohonan', [PermohonanController::class, 'index'])->name('cek-permohonan');

    Route::get('/terima-berkas', [BerkasController::class, 'index'])->name('terima-berkas');

    Route::get('/manajemen-lokasi', [LokasiController::class, 'index'])->name('manajemen-lokasi');
    Route::get('/manajemen-lokasi/tambah', [LokasiController::class, 'create'])->name('manajemen-lokasi.tambah');
    Route::post('/manajemen-lokasi', [LokasiController::class, 'store'])->name('manajemen-lokasi.store');
    Route::get('/manajemen-lokasi/edit/{id}', [LokasiController::class, 'edit'])->name('manajemen-lokasi.edit');
    Route::put('/manajemen-lokasi/{id}', [LokasiController::class, 'update'])->name('manajemen-lokasi.update');

    Route::get('/penyimpanan-berkas', [PenyimpananController::class, 'index'])->name('penyimpanan-berkas');
});
