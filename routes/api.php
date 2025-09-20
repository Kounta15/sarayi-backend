<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\AuthController;

// Route de test pour vérifier le chargement
Route::get('ping', fn () => ['pong' => true]);

Route::prefix('v1')->group(function () {
    // Auth publique
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login',    [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Protégées par token Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('me',           [AuthController::class, 'me']);
    });
});
