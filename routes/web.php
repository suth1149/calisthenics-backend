<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExerciseController as AdminExerciseController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\PtApplicationController as AdminPtApplicationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WorkoutTemplateController;
use App\Http\Controllers\Admin\WorkoutTemplateExerciseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pt\DashboardController as PtDashboardController;
use App\Http\Controllers\Pt\ExerciseController as PtExerciseController;
use App\Http\Controllers\Pt\StudentController as PtStudentController;
use App\Http\Controllers\Pt\WorkoutTemplateController as PtWorkoutTemplateController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

// Auth Routes
Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard chung cho User
Route::middleware(['auth'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Nhóm Route cho Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    // Exercises
    Route::resource('exercises', AdminExerciseController::class)->except(['show']);
    Route::patch('/exercises/{exercise}/toggle-active', [AdminExerciseController::class, 'toggleActive'])
        ->name('exercises.toggle-active');
    Route::patch('/exercises/{exercise}/approve', [AdminExerciseController::class, 'approve'])
        ->name('exercises.approve');
    Route::patch('/exercises/{exercise}/reject', [AdminExerciseController::class, 'reject'])
        ->name('exercises.reject');

    // Categories
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::patch('/categories/{category}/toggle-active', [AdminCategoryController::class, 'toggleActive'])
        ->name('categories.toggle-active');

    // Feedbacks & Exercise Requests
    Route::get('/feedbacks', [AdminFeedbackController::class, 'index'])->name('feedbacks.index');
    Route::patch('/feedbacks/{feedback}/reply', [AdminFeedbackController::class, 'reply'])->name('feedbacks.reply');
    Route::get('/feedbacks/{feedback}/create-exercise', [AdminFeedbackController::class, 'createExercise'])
        ->name('feedbacks.create-exercise');
    Route::post('/feedbacks/{feedback}/store-exercise', [AdminFeedbackController::class, 'storeExercise'])
        ->name('feedbacks.store-exercise');
    Route::delete('/feedbacks/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedbacks.destroy');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');
    Route::patch('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])
        ->name('users.toggle-active');

    // PT applications
    Route::get('/pt-applications', [AdminPtApplicationController::class, 'index'])
        ->name('pt-applications.index');
    Route::patch('/pt-applications/{ptApplication}/approve', [AdminPtApplicationController::class, 'approve'])
        ->name('pt-applications.approve');
    Route::patch('/pt-applications/{ptApplication}/reject', [AdminPtApplicationController::class, 'reject'])
        ->name('pt-applications.reject');

    Route::resource('workout-templates', WorkoutTemplateController::class)->except(['edit', 'update']);
    Route::patch('/workout-templates/{workoutTemplate}/toggle-active', [WorkoutTemplateController::class, 'toggleActive'])
        ->name('workout-templates.toggle-active');

    // Thao tác trên từng bài tập thuộc giáo án (workout_template_exercise)
    Route::get('/workout-template-exercises', [WorkoutTemplateExerciseController::class, 'index'])
        ->name('workout-template-exercises.index');
    Route::get('/workout-templates/{workoutTemplate}/exercises/create', [WorkoutTemplateExerciseController::class, 'create'])
        ->name('workout-template-exercises.create');
    Route::post('/workout-templates/{workoutTemplate}/exercises', [WorkoutTemplateExerciseController::class, 'store'])
        ->name('workout-template-exercises.store');

    Route::get('/workout-template-exercises/{templateExercise}/edit', [WorkoutTemplateExerciseController::class, 'edit'])
        ->name('workout-template-exercises.edit');
    Route::match(['put', 'patch'], '/workout-template-exercises/{templateExercise}', [WorkoutTemplateExerciseController::class, 'update'])
        ->name('workout-template-exercises.update');
    Route::patch('/workout-template-exercises/{templateExercise}/move', [WorkoutTemplateExerciseController::class, 'move'])
        ->name('workout-template-exercises.move');
    Route::delete('/workout-template-exercises/{templateExercise}', [WorkoutTemplateExerciseController::class, 'destroy'])
        ->name('workout-template-exercises.destroy');
});

Route::middleware(['auth', 'role:pt'])->prefix('pt')->name('pt.')->group(function () {
    Route::get('/', [PtDashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [PtDashboardController::class, 'statistics'])->name('statistics');
    Route::get('/students', [PtStudentController::class, 'index'])->name('students.index');
    Route::get('/students/{studentId}', [PtStudentController::class, 'show'])->name('students.show');
    Route::get('/exercises', [PtExerciseController::class, 'index'])->name('exercises.index');
    Route::get('/exercises/create', [PtExerciseController::class, 'create'])->name('exercises.create');
    Route::post('/exercises', [PtExerciseController::class, 'store'])->name('exercises.store');

    Route::get('/workout-templates', [PtWorkoutTemplateController::class, 'index'])
        ->name('workout-templates.index');
    Route::get('/workout-templates/create', [PtWorkoutTemplateController::class, 'create'])
        ->name('workout-templates.create');
    Route::post('/workout-templates', [PtWorkoutTemplateController::class, 'store'])
        ->name('workout-templates.store');
    Route::get('/workout-templates/{workoutTemplate}', [PtWorkoutTemplateController::class, 'show'])
        ->name('workout-templates.show');
    Route::match(['put', 'patch'], '/workout-templates/{workoutTemplate}', [PtWorkoutTemplateController::class, 'update'])
        ->name('workout-templates.update');
    Route::delete('/workout-templates/{workoutTemplate}', [PtWorkoutTemplateController::class, 'destroy'])
        ->name('workout-templates.destroy');
    Route::patch('/workout-templates/{workoutTemplate}/toggle-active', [PtWorkoutTemplateController::class, 'toggleActive'])
        ->name('workout-templates.toggle-active');
});
