<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('demostration_user')->group(base_path('src/demostration/user/infrastructure/routes/api.php'));
