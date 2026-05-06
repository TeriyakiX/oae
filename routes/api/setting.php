<?php

declare(strict_types=1);

use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

// Публичные (без авторизации) - для сайта
Route::prefix('public/settings')->group(function () {
    Route::get('', [SettingController::class, 'publicList']);
});

// Админские (с авторизацией)
Route::prefix('admin/settings')->middleware(['auth:admin'])->group(function () {
    Route::get('', [SettingController::class, 'list']);
    Route::put('', [SettingController::class, 'update']);
});
