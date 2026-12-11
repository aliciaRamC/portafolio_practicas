<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnidadController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 📊 Panel principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 📚 Temario
    Route::get('/temario', [DashboardController::class, 'temario'])->name('temario');

    // 🎨 Páginas de UI
    Route::view('/ui/color', 'ui.color')->name('ui.color');
    Route::view('/ui/tipografia', 'ui.tipografia')->name('ui.tipografia');
    Route::view('/ui/iconos', 'ui.iconos')->name('ui.iconos');
    Route::view('/pagina-ejemplo', 'ui.ejemplo')->name('ejemplo');
});

// 📘 Unidades del Portafolio
Route::get('/unidad/{numero}', [UnidadController::class, 'show'])->name('unidad.show');
Route::get('/unidad/1', [UnidadController::class, 'show'])->name('unidad.1');
Route::get('/unidad/2', [UnidadController::class, 'show'])->name('unidad.2');
Route::get('/unidad/3', [UnidadController::class, 'show'])->name('unidad.3');
Route::get('/unidad/4', [UnidadController::class, 'show'])->name('unidad.4');
Route::get('/unidad/5', [UnidadController::class, 'show'])->name('unidad.5');

// 🌐 Módulos de API con Laravel
Route::get('/modulo/api/{numero}', [UnidadController::class, 'showApi'])
    ->where('numero', '[1-5]|6-7')
    ->name('modulo.api.show');