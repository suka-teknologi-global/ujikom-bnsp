<?php

use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::view('/', 'welcome')->name('welcome');
    Route::get('/pendaftaran-peserta', [\App\Http\Controllers\Pendaftaran::class, 'index'])->name('pendaftaran.index');
    Route::post('/pendaftaran-peserta', [\App\Http\Controllers\Pendaftaran::class, 'store'])->name('pendaftaran.store');
});
