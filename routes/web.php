<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonajeController;
use App\Http\Controllers\MonedaController;
use App\Http\Controllers\SkinController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\Admin\AuthController;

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

// Admin Authentication Routes (Public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Routes (Protected)
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Personajes
    Route::get('personajes/export', [PersonajeController::class, 'export'])->name('personajes.export');
    Route::post('personajes/bulk-delete', [PersonajeController::class, 'bulkDelete'])->name('personajes.bulk-delete');
    Route::resource('personajes', PersonajeController::class);
    
    // Monedas
    Route::get('monedas/export', [MonedaController::class, 'export'])->name('monedas.export');
    Route::post('monedas/bulk-delete', [MonedaController::class, 'bulkDelete'])->name('monedas.bulk-delete');
    Route::resource('monedas', MonedaController::class);
    
    // Skins
    Route::get('skins/export', [SkinController::class, 'export'])->name('skins.export');
    Route::post('skins/bulk-delete', [SkinController::class, 'bulkDelete'])->name('skins.bulk-delete');
    Route::resource('skins', SkinController::class);
    
    // Avatares
    Route::post('avatares/bulk-delete', [AvatarController::class, 'bulkDelete'])->name('avatares.bulk-delete');
    Route::resource('avatares', AvatarController::class)->parameters([
        'avatares' => 'avatar'
    ]);
});
