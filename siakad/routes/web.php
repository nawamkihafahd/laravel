<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\UjianController; // <-- Add this import


Route::get('/', function () {
    return view('welcome');
});


Route::resource('siswa', SiswaController::class);
Route::resource('peserta', PesertaController::class);
Route::resource('matapelajaran', MataPelajaranController::class);
Route::resource('ujian', UjianController::class);
Route::post('ujian/storepeserta', [UjianController::class, 'storePeserta'])->name('ujian.storepeserta');
Route::post('ujian/updatepeserta', [UjianController::class, 'updatePeserta'])->name('ujian.updatepeserta');
Route::post('ujian/destroypeserta', [UjianController::class, 'destroyPeserta'])->name('ujian.destroypeserta');

