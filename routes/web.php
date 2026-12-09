<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AlquilerController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\PersonalAlmacenController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('home'))->name('home');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['destroy']);

        Route::resource('personal-almacen', PersonalAlmacenController::class)
            ->parameters(['personal-almacen' => 'personalAlmacen'])
            ->except(['destroy']);
        Route::patch('personal-almacen/{personalAlmacen}/cambiar-estado', [PersonalAlmacenController::class, 'cambiarEstado'])
            ->name('personal-almacen.cambiar-estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Administrador y Atención al cliente
    Route::middleware('rol:administrador,atencion')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['create', 'store', 'edit', 'update']);

        Route::resource('alquileres', AlquilerController::class)
            ->parameters(['alquileres' => 'alquiler'])
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario con sesión
    Route::get('/agenda', AgendaController::class)->name('agenda');

    Route::resource('clientes', ClienteController::class)
        ->only(['index', 'show']);

    Route::patch('alquileres/{alquiler}/estado', [AlquilerController::class, 'cambiarEstado'])
        ->name('alquileres.estado');
    Route::resource('alquileres', AlquilerController::class)
        ->parameters(['alquileres' => 'alquiler'])
        ->only(['index', 'show']);

    Route::resource('devoluciones', DevolucionController::class)
        ->parameters(['devoluciones' => 'devolucion']);
});