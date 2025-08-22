<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

// Rute untuk menampilkan formulir
Route::get('/laporan/create', [LaporanController::class, 'index'])->name('laporan.create');

Route::get('/', function () {
    return redirect()->route('laporan.create');
});

Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/create', [LaporanController::class, 'index'])->name('create');
    Route::post('/store', [LaporanController::class, 'store'])->name('store');
    Route::get('/{laporan}', [LaporanController::class, 'show'])->name('show');
});