<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonajeController;
use App\Http\Controllers\MonedaController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\AuthController;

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

// Authentication Routes (Public)
Route::prefix('v1/auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Protected auth routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/validate-token', [AuthController::class, 'validateToken']);
        Route::get('/tokens', [AuthController::class, 'getTokens']);
    });
});

// Public API Routes (no authentication required)
Route::prefix('v1')->group(function () {
    
    // Productos (General - todos los tipos)
    Route::get('/productos', [ProductoController::class, 'apiIndex']);
    Route::get('/productos/juego/{juego}', [ProductoController::class, 'apiByGame']);
    Route::get('/productos/disney', [ProductoController::class, 'apiDisneyProducts']);
    Route::get('/productos/destacados', [ProductoController::class, 'apiDestacados']);
    Route::get('/productos/ofertas-diarias', [ProductoController::class, 'apiOfertasDiarias']);
    Route::get('/productos/buscar', [ProductoController::class, 'apiSearch']);
    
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
    
    // MercadoPago - Configuración pública
    Route::get('/mercadopago/config', [MercadoPagoController::class, 'getPublicConfig']);
    
    // MercadoPago - Crear preferencia (público para pruebas)
    Route::post('/mercadopago/preference', [MercadoPagoController::class, 'createPreference']);
    
    // MercadoPago - Webhook (debe estar sin autenticación)
    Route::post('/mercadopago/webhook', [MercadoPagoController::class, 'webhook']);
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
    
    // MercadoPago - Crear preferencia de pago (requiere autenticación)
    Route::post('/mercadopago/create-preference', [MercadoPagoController::class, 'createPreference']);
});
