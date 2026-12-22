<?php

use App\Http\Controllers\Api\SimulacaoController;
use Illuminate\Support\Facades\Route;

Route::prefix('simulacoes')->group(function () {
    Route::get('/', [SimulacaoController::class, 'index']);
    Route::post('/calcular', [SimulacaoController::class, 'calcular']);
    Route::post('/', [SimulacaoController::class, 'store']);
    Route::get('/{simulacao}', [SimulacaoController::class, 'show']);
});