<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;


Route::apiResource('exams', App\Http\Controllers\Exam\ExamController::class);
Route::apiResource('packages', App\Http\Controllers\Package\PackageController::class)->only('store', 'destroy', 'show', 'index');
Route::apiResource('exam-orders', App\Http\Controllers\Exam\ExamOrderController::class);
Route::get('/exam-orders/{exam_order}/pdf', [App\Http\Controllers\Pdf\PdfController::class, 'pdf']);