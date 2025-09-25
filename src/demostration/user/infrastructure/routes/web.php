<?php

use Illuminate\Support\Facades\Route;
use Src\demostration\user\application\Http\Controllers\Web\LoginController;

// use Src\demostration\user\application\http\controllers\web\RegisterController; // Asumo que también harás uno
// use Src\demostration\user\application\http\controllers\web\ForgotPasswordController; // Asumo que también harás uno

// Rutas accesibles para usuarios NO autenticados
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    // Rutas de registro (si las implementas)
    // Route::get('register', [RegisterController::class, 'create'])->name('register');
    // Route::post('register', [RegisterController::class, 'store']);

    // Rutas de recuperación de contraseña (si las implementas)
    // Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    // Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    // Las rutas para resetear password tendrían que ser añadidas aquí también
    // Route::get('reset-password/{token}', [...])->name('password.reset');
    // Route::post('reset-password', [...])->name('password.update');
});

// Ruta para logout, accesible para usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
});