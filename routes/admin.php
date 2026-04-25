<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ContentController;

Route::prefix('admin')->group(function () {
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/chart', [DashboardController::class, 'chart']);
    Route::get('/dashboard/recent', [DashboardController::class, 'recentActivity']);

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::post('/users/{id}/verify', [UserController::class, 'verify']);
    Route::post('/users/{id}/password', [UserController::class, 'changePassword']);

    Route::get('/content/videos', [ContentController::class, 'videos']);
    Route::post('/content/videos/{id}', [ContentController::class, 'videoAction']);
    Route::get('/content/services', [ContentController::class, 'services']);
    Route::post('/content/services/{id}', [ContentController::class, 'serviceAction']);
    Route::get('/content/projects', [ContentController::class, 'projects']);
    Route::post('/content/projects/{id}', [ContentController::class, 'projectAction']);
    Route::get('/content/reports', [ContentController::class, 'reports']);
    Route::post('/content/reports/{id}', [ContentController::class, 'resolveReport']);
});