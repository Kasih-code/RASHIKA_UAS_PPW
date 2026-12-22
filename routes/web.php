<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('permintaan.index')
    : redirect()->route('login'));

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');

    Route::middleware('role:pemohon')->group(function (): void {
        Route::get('/permintaan/create', [PermintaanController::class, 'create'])->name('permintaan.create');
        Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
        Route::post('/permintaan/{permintaan}/batalkan', [PermintaanController::class, 'cancel'])->name('permintaan.cancel');
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::post('/permintaan/{permintaan}/putusan', [PermintaanController::class, 'decide'])->name('permintaan.decide');
    });

    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
});
