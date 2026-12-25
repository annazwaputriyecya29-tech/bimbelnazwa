<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\KelasBimbelController;
use App\Http\Controllers\JadwalBelajarController;
use App\Http\Controllers\PembayaranController;

// HALAMAN LOGIN
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

});

// HALAMAN YANG HARUS LOGIN
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Data Siswa
    Route::resource('siswa', SiswaController::class);

    // Data Orang Tua
    Route::resource('orang-tua', OrangTuaController::class);

    // Data Kelas
    Route::resource('kelas', KelasBimbelController::class);

    // Jadwal Belajar
    Route::resource('jadwal', JadwalBelajarController::class);

    // Pembayaran
    Route::resource('pembayaran', PembayaranController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Halaman awal
Route::get('/', function () {
    return redirect()->route('dashboard');
});