<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticuloController;
use App\Http\Controllers\Api\CategoriaController;

// Tus rutas de la API
Route::apiResource('articulos', ArticuloController::class);
Route::apiResource('categorias', CategoriaController::class);