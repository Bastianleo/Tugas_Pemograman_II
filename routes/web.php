<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\TokoController;

// Latihan
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// Tugas
Route::prefix('toko')->group(function () {
    Route::get('/', [TokoController::class, 'index']);
    Route::get('/beli/{kode}', [TokoController::class, 'beli']);
});