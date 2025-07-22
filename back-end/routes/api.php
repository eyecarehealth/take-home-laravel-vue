<?php

use App\Http\Controllers\ExamPrintController;
use App\Http\Controllers\PrintExamsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\PackageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('exams', ExamController::class);
Route::apiResource('packages', PackageController::class);

Route::post('/exams/print', PrintExamsController::class);