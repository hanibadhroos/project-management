<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // مسارات التسجيل وتسجيل الدخول
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // مسارات تتطلب تسجيل الدخول
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Projects - فقط للادمن
        Route::apiResource('projects', ProjectController::class)->middleware('role:admin');

        // Tasks
        Route::get('/projects/{project_id}/tasks', [TaskController::class, 'index']);
        Route::post('/projects/{project_id}/tasks', [TaskController::class, 'store'])->middleware('role:manager');
        Route::apiResource('tasks', TaskController::class)->only(['show', 'update', 'destroy']);

        // Comments
        Route::get('/tasks/{task_id}/comments', [CommentController::class, 'index']);
        Route::post('/tasks/{task_id}/comments', [CommentController::class, 'store'])->middleware('role:user,manager');

        // Filtering
        Route::post('/tasks/filtering', [TaskController::class, 'Filtering']);
    });

});
