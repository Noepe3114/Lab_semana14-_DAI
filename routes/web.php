<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController; // Vincula tu controlador

// Rutas oficiales del laboratorio
Route::get('/', [StoreController::class, 'index']);
Route::get('/checkout/{product}', [StoreController::class, 'checkout']);
Route::post('/checkout/{product}', [StoreController::class, 'processCheckout']);