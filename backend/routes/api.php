<?php

use App\Http\Controllers\API\PacotesController;
use App\Http\Controllers\API\ExamesController;
use Illuminate\Support\Facades\Route;

Route::get('/exames', [ExamesController::class, 'selectAll']);
Route::post('/exames', [ExamesController::class, 'criarNovoExame']);
Route::post('/pacotes', [PacotesController::class, 'criarPacote']);
Route::get('/listarpacotes', [PacotesController::class, 'listarPacotes']);
