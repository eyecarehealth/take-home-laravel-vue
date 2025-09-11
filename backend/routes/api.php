<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PDFController;



// API Routes
Route::middleware('api')->group(function () {
    // Exam management routes
    Route::apiResource('exams', ExamController::class);
    Route::get('exams-quick', [ExamController::class, 'quickList']);
    
    // Package management routes  
    Route::apiResource('packages', PackageController::class);
    Route::get('packages-quick', [PackageController::class, 'quickList']);
    
    // PDF generation route
    Route::post('generate-pdf', [PDFController::class, 'generateExamReports']);
});

// User route (commented out since Sanctum is not installed)
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });