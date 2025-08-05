<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ExamController;
use App\Http\Controllers\API\PackageController;
use App\Http\Controllers\API\PDFController;
use App\Http\Controllers\API\RequestController;

Route::apiResource('exams', ExamController::class);
Route::apiResource('packages', PackageController::class);
Route::apiResource('requests', RequestController::class)->except(['update', 'destroy']);
Route::get('requests/{request}/pdf', [PDFController::class, 'generatePDF']);
Route::post('requests/{request}/items', [RequestController::class, 'store']);