<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController; 
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin; 

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// === Grup Gembok Utama (Semua yang di dalam sini wajib Login) ===
Route::middleware('auth')->group(function () {
    
    // Rute Profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // === 1. Rute yang BISA diakses Semua (Mahasiswa & Admin) ===
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

    // === 2. Rute KHUSUS ADMIN (Dijaga ketat oleh IsAdmin) ===
    Route::middleware([IsAdmin::class])->group(function () {
        Route::get('/mahasiswa/cetak-pdf', [MahasiswaController::class, 'cetakPdf']);
        Route::get('/mahasiswa/create', [MahasiswaController::class, 'create']);
        Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
        Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit']);
        Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);
        Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']);
    });

});

require __DIR__.'/auth.php';