<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LokasiController;
use App\Http\Controllers\Api\JabatanController;
use App\Http\Controllers\Api\PegawaiController;

Route::prefix('v1')->group(function () {
    Route::get('/lokasi', [LokasiController::class, 'index']);
    Route::get('/jabatan/{lokasiId}', [JabatanController::class, 'getByLokasi']);
    Route::get('/pegawai/{lokasiId}/{jabatanId}', [PegawaiController::class, 'getByLokasiAndJabatan']);
});