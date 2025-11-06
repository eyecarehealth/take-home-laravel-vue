<?php

use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\ExamPackageController;
use App\Http\Controllers\Api\ExamRequestController;
use App\Http\Controllers\Api\ExamRequestItemController;
use App\Http\Controllers\Api\ExamRequestPackageController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->as('api.v1.')
    ->group(function (): void {
        Route::apiResource('exams', ExamController::class);
        Route::apiResource('exam-packages', ExamPackageController::class);
        Route::apiResource('exam-requests', ExamRequestController::class);

        Route::get('exam-requests/{examRequest}/pdf', [ExamRequestController::class, 'pdf'])
            ->name('exam-requests.pdf');

        Route::post('exam-requests/{examRequest}/items', [ExamRequestItemController::class, 'store'])
            ->name('exam-requests.items.store');
        Route::delete('exam-requests/{examRequest}/items/{examRequestItem}', [ExamRequestItemController::class, 'destroy'])
            ->name('exam-requests.items.destroy');

        Route::post('exam-requests/{examRequest}/packages/{examPackage}', [ExamRequestPackageController::class, 'store'])
            ->name('exam-requests.packages.store');
    });
