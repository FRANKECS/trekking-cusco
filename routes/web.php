<?php

use App\Http\Controllers\AlquilerController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\PersonalAlmacenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('clientes', ClienteController::class);

Route::resource('personal-almacen', PersonalAlmacenController::class)
    ->parameters(['personal-almacen' => 'personalAlmacen'])
    ->except(['destroy']);

Route::patch('personal-almacen/{personalAlmacen}/cambiar-estado', [PersonalAlmacenController::class, 'cambiarEstado'])
    ->name('personal-almacen.cambiar-estado');

Route::resource('alquileres', AlquilerController::class)
    ->parameters(['alquileres' => 'alquiler']);

Route::resource('devoluciones', DevolucionController::class)
    ->parameters(['devoluciones' => 'devolucion']);