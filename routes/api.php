<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AutorController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\LibroController;
use App\Http\Controllers\Api\PrestamoController;

// Estas rutas crean automáticamente los endpoints: index, store, show, update y delete [cite: 19, 22, 23, 24, 25]
Route::apiResource('autores', AutorController::class);
Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('libros', LibroController::class);
Route::apiResource('prestamos', PrestamoController::class);