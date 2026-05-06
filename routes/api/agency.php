<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AgencyController;
use Illuminate\Support\Facades\Route;

// Публичные (без авторизации)
Route::prefix('public/agencies')->group(function () {
    Route::get('', [AgencyController::class, 'list']);
    Route::get('{id}', [AgencyController::class, 'item']);
});

// Админские
Route::prefix('admin/agencies')->group(function () {
    Route::get('', [AgencyController::class, 'list']);
    Route::post('', [AgencyController::class, 'create']);
    Route::get('{id}', [AgencyController::class, 'item']);
    Route::put('{id}', [AgencyController::class, 'update']);
    Route::delete('{id}', [AgencyController::class, 'delete']);
});
