<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/admins')
    ->middleware(['auth:admin', 'admin.role:super_admin'])
    ->group(function () {
        Route::get('', [AdminController::class, 'list']);
        Route::post('', [AdminController::class, 'store']);
        Route::get('{id}', [AdminController::class, 'show']);
        Route::put('{id}', [AdminController::class, 'update']);
        Route::delete('{id}', [AdminController::class, 'destroy']);
    });
