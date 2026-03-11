<?php

use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/', [\App\Http\Controllers\LandingPageController::class, 'index'])->name('welcome');
    Route::get('/pendaftaran-peserta', [\App\Http\Controllers\Pendaftaran::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran-peserta', [\App\Http\Controllers\Pendaftaran::class, 'store'])->name('pendaftaran.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/cetak-sertifikat/{record}', \App\Http\Controllers\CetaSertifikat::class)->name('cetak.sertifikat');
    Route::post('/cetak-sertifikat-bulk', \App\Http\Controllers\BulkCetakSertifikat::class)->name('cetak.sertifikat.bulk');
    Route::get('/cetak-sertifikat-bulk', [\App\Http\Controllers\BulkCetakSertifikat::class, 'handleBulk'])->name('cetak.sertifikat.bulk.get');
});
