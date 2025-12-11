<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\RequestController;

Route::prefix('v1')->group(function () {

    Route::prefix('exams')->group(function () {
        Route::get('/', [ExamController::class, 'getAll']);
        Route::post('/', [ExamController::class, 'create']);
        Route::put('/{id}', [ExamController::class, 'update']);
        Route::delete('/{id}', [ExamController::class, 'remove']);
    });

    Route::prefix('packages')->group(function () {
        Route::get('/', [PackageController::class, 'getAll']);
        Route::post('/', [PackageController::class, 'create']);
        Route::put('/{id}', [PackageController::class, 'update']);
        Route::delete('/{id}', [PackageController::class, 'remove']);
    });

    Route::prefix('request')->group(function () {
        Route::post('/generateFile', [RequestController::class, 'generateFile']);
    });
});
