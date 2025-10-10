<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonajeController;
use App\Http\Controllers\MonedaController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CarritoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API Routes (no authentication required)
Route::prefix('v1')->group(function () {
    
    // Personajes
    Route::get('/personajes', [PersonajeController::class, 'apiIndex']);
    Route::get('/personajes/{personaje}', [PersonajeController::class, 'apiShow']);
    
    // Monedas
    Route::get('/monedas', [MonedaController::class, 'apiIndex']);
    Route::get('/monedas/{moneda}', [MonedaController::class, 'apiShow']);
    
    // Skins
    Route::get('/skins', [SkinController::class, 'apiIndex']);
    Route::get('/skins/{skin}', [SkinController::class, 'apiShow']);
    
    // Avatares
    Route::get('/avatares', [AvatarController::class, 'apiIndex']);
    Route::get('/avatares/{avatar}', [AvatarController::class, 'apiShow']);
});

// Protected API Routes (authentication required)
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    
    // Carrito
    Route::get('/carrito', [CarritoController::class, 'apiIndex']);
    Route::get('/carrito/{carrito}', [CarritoController::class, 'apiShow']);
    Route::post('/carrito', [CarritoController::class, 'apiStore']);
    Route::put('/carrito/items/{item}', [CarritoController::class, 'apiUpdateItem']);
    Route::delete('/carrito/items/{item}', [CarritoController::class, 'apiDestroyItem']);
    Route::post('/carrito/{carrito}/checkout', [CarritoController::class, 'apiCheckout']);
});
