<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::apiResources(['exams' => App\Http\Controllers\ExamController::class]);
