<?php

use App\Http\Controllers\Equipo1Controller;
use App\Http\Controllers\OperationsController;
use App\Http\Controllers\Equipo1Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/generate-password', [
    OperationsController::class,
    'generate',
]);


// Equipo 1: conversión de monedas (docs/EQUIPO-1.md)
Route::prefix('equipo-1')->group(function () {
    Route::get('/tasas', [Equipo1Controller::class, 'tasas']);
    Route::post('/convertir', [Equipo1Controller::class, 'convertir']);
});
