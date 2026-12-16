<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EventController;
use Illuminate\Support\Facades\Route;

// Otomatis berawalan /api, jadi URL akhirnya /api/v1/...
Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    // Publik (tanpa login)
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}/check', [EventController::class, 'check'])->whereNumber('id');
    Route::get('/events/{id}', [EventController::class, 'show'])->whereNumber('id');

    // Perlu login (token)
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

    // Khusus admin
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update'])->whereNumber('id');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->whereNumber('id');
    });
});