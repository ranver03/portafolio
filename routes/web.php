<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('auth/login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

// Carga las rutas web de tu contexto 'Demostration\User'
require base_path('src/demostration/user/infrastructure/routes/web.php');


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
