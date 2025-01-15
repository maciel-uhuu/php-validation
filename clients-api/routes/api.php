<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;


// Rotas da API
Route::middleware('api')->group(function () {
    // Recurso completo para a API (sem incluir create e edit)
    Route::apiResource('clients', ClientController::class)->except(['create', 'edit']);

    // Rota para deleção em massa
    Route::delete('clients/mass-delete', [ClientController::class, 'massDelete']);
});


// Rota para o login
Route::post('/login', [AuthController::class, 'login']);

// Rota para o logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
