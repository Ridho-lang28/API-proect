<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanenController; // import controller

// Membuat endpoint URL /data-panen
Route::get('/panen', [PanenController::class, 'index']);