<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\TindakanController;
use App\Http\Controllers\RekamObatController;
use App\Http\Controllers\RekamTindakanController;
use App\Http\Controllers\DisposisiController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem IGD Rumah Sakit
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('registrasi.index');
});

// Route Utama untuk Pelayanan Pasien
Route::resource('pasien', PasienController::class);
Route::resource('petugas', PasienController::class);

Route::resource('registrasi', RegistrasiController::class);
Route::resource('disposisi', DisposisiController::class);

// Route untuk Rekam Medis (Obat & Tindakan)
Route::resource('rekam_obat', RekamObatController::class);
Route::resource('rekam_tindakan', RekamTindakanController::class);

// Route Master Data (Logistik & SDM)
Route::resource('obat', ObatController::class);
Route::resource('tindakan', TindakanController::class);
Route::resource('petugas', PetugasController::class);