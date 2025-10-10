<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonajeController;
use App\Http\Controllers\MonedaController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\AvatarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Personajes
    Route::resource('personajes', PersonajeController::class);
    
    // Monedas
    Route::resource('monedas', MonedaController::class);
    
    // Skins
    Route::resource('skins', SkinController::class);
    
    // Avatares
    Route::resource('avatares', AvatarController::class)->parameters([
        'avatares' => 'avatar'
    ]);
});
