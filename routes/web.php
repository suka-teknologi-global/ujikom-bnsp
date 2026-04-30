<?php

use Illuminate\Support\Facades\Route;


Route::get('/', [\App\Http\Controllers\LandingPageController::class, 'index'])->name('welcome');
Route::get('/pendaftaran-peserta', [\App\Http\Controllers\Pendaftaran::class, 'index'])->name('pendaftaran.index');
Route::post('/pendaftaran-peserta', [\App\Http\Controllers\Pendaftaran::class, 'store'])->name('pendaftaran.store');

Route::middleware('auth')->group(function () {
    Route::get('/cetak-sertifikat/{record}', \App\Http\Controllers\CetaSertifikat::class)->name('cetak.sertifikat');
    Route::post('/cetak-sertifikat-bulk', \App\Http\Controllers\BulkCetakSertifikat::class)->name('cetak.sertifikat.bulk');
    Route::get('/cetak-sertifikat-bulk', [\App\Http\Controllers\BulkCetakSertifikat::class, 'handleBulk'])->name('cetak.sertifikat.bulk.get');
    Route::get('/cetak-berita-acara/{record}', \App\Http\Controllers\CetakBeritaAcara::class)->name('ujikom.cetak-berita-acara');
    Route::get('/cetak-laporan-ujikom/{record}', \App\Http\Controllers\CetakLaporanUjikom::class)->name('ujikom.cetak-laporan-ujikom');
    Route::get('/cetak-daftar-hadir/{record}', \App\Http\Controllers\CetakDaftarHadir::class)->name('ujikom.cetak-daftar-hadir');
    Route::get('/export-nilai-siswa/{record}', \App\Http\Controllers\ExportNilaiSiswaController::class)->name('nilai-siswa.export');
    Route::get('/unduh-sertifikat-siswa/{filename}', \App\Http\Controllers\UnduhSertifikatSiwa::class)
        ->where('filename', '.*')
        ->name('sertifikat.bulk.download');
});
