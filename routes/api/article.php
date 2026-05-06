<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ArticleController;
use Illuminate\Support\Facades\Route;

// Публичные (без авторизации)
Route::prefix('public/articles')->group(function () {
    Route::get('', [ArticleController::class, 'list']);
    Route::get('{id}', [ArticleController::class, 'item']);
});

// Админские (с авторизацией)
Route::prefix('admin/articles')->group(function () {
    Route::get('', [ArticleController::class, 'list']);
    Route::post('', [ArticleController::class, 'create']);
    Route::get('{id}', [ArticleController::class, 'item']);
    Route::put('{id}', [ArticleController::class, 'update']);
    Route::delete('{id}', [ArticleController::class, 'delete']);
});
