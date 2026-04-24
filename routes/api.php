<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/volunteer/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/volunteer/logout', [AuthController::class, 'logout']);
    Route::get('/volunteer/me', [AuthController::class, 'me']);
});
