<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::apiResource(
    name: 'exams',
    controller: App\Http\Controllers\Api\ExamController::class,
    options: ['only' => ['index', 'store', 'destroy']],
);

Route::apiResource(
    name: 'packages',
    controller: App\Http\Controllers\Api\PackageController::class,
    options: ['only' => ['index', 'store', 'destroy']],
);

Route::get('request-exam', App\Http\Controllers\Api\RequestExamController::class);
