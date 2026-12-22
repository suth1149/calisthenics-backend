<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\PtApplicationController;
use App\Http\Controllers\Api\PtController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\WorkoutLogController;
use App\Http\Controllers\Api\WorkoutTemplateController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'store']);
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/exercises', [ExerciseController::class, 'index']);
Route::get('/workout-templates', [WorkoutTemplateController::class, 'index']);
Route::get('/workout-templates/{id}', [WorkoutTemplateController::class, 'show']);

Route::middleware('api.token')->group(function () {
    Route::get('/me', [LoginController::class, 'me']);
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::get('/workout-logs', [WorkoutLogController::class, 'index']);
    Route::get('/pts', [PtController::class, 'index']);
    Route::get('/pts/my', [PtController::class, 'my']);
    Route::get('/pts/my/summary', [PtController::class, 'summary']);
    Route::get('/pts/my/students', [PtController::class, 'students']);
    Route::get('/pts/my/students/{studentId}', [PtController::class, 'studentDetail']);
    Route::post('/pts/{ptId}/enroll', [PtController::class, 'enroll']);
    Route::delete('/pts/my', [PtController::class, 'cancel']);

    Route::post('/workout-templates', [WorkoutTemplateController::class, 'store']);
    Route::post('/workout-templates/{id}/clone', [WorkoutTemplateController::class, 'clone']);

    Route::get('/pt-applications/my', [PtApplicationController::class, 'my']);
    Route::post('/pt-applications', [PtApplicationController::class, 'store']);
    Route::post('/workout-logs', [WorkoutLogController::class, 'store']);
    Route::post('/feedbacks', [FeedbackController::class, 'store']);
});
