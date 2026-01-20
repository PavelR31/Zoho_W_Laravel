<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas de Zoho Creator (Protegidas por validación de token)
Route::middleware(\App\Http\Middleware\ZohoConnect::class)->group(function () {
    Route::apiResource('articulos', \App\Http\Controllers\ArticuloController::class);
    Route::apiResource('clientes', \App\Http\Controllers\ClienteController::class);
    Route::apiResource('facturas', \App\Http\Controllers\FacturaController::class);
});
