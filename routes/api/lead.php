<?php

declare(strict_types=1);

use App\Http\Controllers\Api\LeadController;
use Illuminate\Support\Facades\Route;

// Публичные (без авторизации)
Route::prefix('public/leads')->group(function () {
    Route::post('', [LeadController::class, 'store']);
});

// Админские - временно без авторизации
Route::prefix('admin/leads')->group(function () {
    Route::get('', [LeadController::class, 'list']);
    Route::get('{id}', [LeadController::class, 'show']);
    Route::put('{id}', [LeadController::class, 'update']);
    Route::delete('{id}', [LeadController::class, 'destroy']);
});
