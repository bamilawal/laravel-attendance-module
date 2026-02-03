<?php

use Illuminate\Support\Facades\Route;
use Bamilawal\AttendanceModule\Http\Controllers\Api\AttendanceController;

Route::prefix('attendance')
    ->middleware(['auth:sanctum']) // or any auth middleware
    ->group(function () {
        Route::post('/mark', [AttendanceController::class, 'mark']);
        Route::post('/mark-bulk', [AttendanceController::class, 'markBulk']);
        Route::get('/student-summary/{studentId}', [AttendanceController::class, 'studentSummary']);
        Route::get('/class-daily-summary/{classId}', [AttendanceController::class, 'classDailySummary']);
        Route::get('/student-daily-status/{studentId}/{date}', [AttendanceController::class, 'studentDailyStatus']);
    });
    
    Route::get('/student-export-excel/{studentId}', [AttendanceController::class, 'exportStudentExcel']);
    Route::get('/student-export-pdf/{studentId}', [AttendanceController::class, 'exportStudentPdf']);

