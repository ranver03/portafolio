<?php

use Illuminate\Support\Facades\Route;
use Src\demostration\user\infrastructure\controllers\AuthController;

//use Src\demostration\user\infrastructure\controllers\ExampleGETController;

// Simpele route example
// Route::get('/', [ExampleGETController::class, 'index']);

//Authenticathed route example
// Route::middleware(['auth:sanctum','activitylog'])->get('/', [ExampleGETController::class, 'index']);

Route::post('/inicio', [AuthController::class, 'inicio']);