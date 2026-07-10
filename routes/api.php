<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\AuthController;

// Route Autentikasi (Tidak perlu token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route API yang Diproteksi Sanctum (Wajib Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    // apiResource otomatis menangani index, store, show, update, destroy
    Route::apiResource('harvests', PanenController::class);
});