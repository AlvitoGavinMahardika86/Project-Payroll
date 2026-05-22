<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

use App\Http\Controllers\GajiController;

Route::middleware(['auth'])->group(function () {
    // Alamat lama yang sudah ada
    Route::get('/gaji', [GajiController::class, 'index'])->name('gaji.index');
    Route::get('/gaji/create', [GajiController::class, 'create'])->name('gaji.create');
    Route::post('/gaji/store', [GajiController::class, 'store'])->name('gaji.store');

    // TAMBAHKAN 4 ROUTE BARU INI:
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard'); // Memastikan route dashboard aman
    Route::get('/gaji/{id}/edit', [GajiController::class, 'edit'])->name('gaji.edit');
    Route::put('/gaji/{id}/update', [GajiController::class, 'update'])->name('gaji.update');
    Route::delete('/gaji/{id}/hapus', [GajiController::class, 'destroy'])->name('gaji.destroy');
});
