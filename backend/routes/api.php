<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;


Route::apiResource('exams', App\Http\Controllers\ExamController::class);
Route::apiResource('packages', App\Http\Controllers\PackageController::class)->only('store', 'delete', 'show');
Route::apiResource('exam-orders', App\Http\Controllers\ExamOrderController::class)->only('show', 'store', 'update', 'delete');
Route::get('/exam-orders/{exam_order}/pdf', [PdfController::class, 'pdf']);