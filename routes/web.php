<?php

use Illuminate\Support\Facades\Route;

// API маршруты не трогаем
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '^(?!api).*');  // 👈 Исключаем все что начинается с /api
