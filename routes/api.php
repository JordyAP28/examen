<?php

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Rutas de categorias
Route::post('/categoria', [CategoriaController::class, 'store']);
Route::get('/categorias', [CategoriaController::class, 'index']);
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show']);
Route::put('/categoria/{categoria}',[CategoriaController::class, 'update']);
Route::delete('/categoria/{categoria}',[CategoriaController::class, 'destroy']);

//Rutas de producto
Route::get('/consultar-todos-producto',[ProductoController::class, 'index']);
Route::get('/consultar-producto/{producto}',[ProductoController::class, 'show']);
Route::post('/guardar-producto',[ProductoController::class, 'store']);
Route::put('/actualizar-producto/{producto}',[ProductoController::class, 'update']);
Route::delete('/eliminar-producto/{producto}',[ProductoController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});