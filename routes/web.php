<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PesertaDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Peserta\PendaftaranController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('peserta.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Khusus ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('events', EventController::class)->except('show');
        Route::resource('kategoris', KategoriController::class);
    });

// Khusus PESERTA
Route::middleware(['auth', 'role:peserta'])
    ->prefix('peserta')
    ->name('peserta.')
    ->group(function () {
        Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/events', [PendaftaranController::class, 'events'])->name('events.index');
        Route::get('/events/{event}/daftar', [PendaftaranController::class, 'create'])->name('events.daftar');
        Route::post('/events/{event}/daftar', [PendaftaranController::class, 'store'])->name('events.store');
        Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::post('/pendaftaran/{id}/upload-bukti', [PendaftaranController::class, 'uploadBukti'])->name('pendaftaran.upload-bukti');
        Route::get('/pendaftaran/{id}/bukti', [PendaftaranController::class, 'lihatBukti'])->name('pendaftaran.bukti');
    });

Route::get('/dashboard-api', fn () => view('dashboard-api'))
    ->middleware('auth')
    ->name('dashboard-api');

require __DIR__.'/auth.php';