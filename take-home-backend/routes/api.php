<?php

use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PDFGeneratorController;

use Illuminate\Support\Facades\Route;

Route::apiResource('exames', ExamController::class);
Route::apiResource('pacotes', PackageController::class)->parameters([
    'pacotes' => 'package'
]);

Route::post('/gerar-pdf', PDFGeneratorController::class);
