<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProvinciaController;
use App\Http\Controllers\TipoAtraccionController;
use App\Http\Controllers\LugarTuristicoController;
use App\Http\Controllers\AuthController;

// Rutas Auth
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.submit');

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Middleware auth
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function() {
        return redirect()->route('provincias.index');
    })->name('dashboard');

    // CRUD recursos
    Route::resource('provincias', ProvinciaController::class);
    Route::resource('lugar_turistico', LugarTuristicoController::class);
    Route::resource('tipo_atraccion', TipoAtraccionController::class);
});

// Ruta raíz
Route::get('/', function () {
    return view('welcome');
})->name('welcome'); // <--- agregamos el nombre

