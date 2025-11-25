<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SlotActivationController;

// Login returns a token ONLY if user has an "assigned" slot for the given product
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:api-login');
// public endpoint for clients to check the latest version of an app
Route::get('/latest-version', [\App\Http\Controllers\Api\VersionController::class, 'latest']);

Route::middleware('auth:sanctum')->group(function () {
    // Activate the assigned slot on this device (claims the slot => active)
    Route::post('/slots/{slot}/activate', [SlotActivationController::class, 'activate']);

    // Optional: quick entitlement/health check on app startup
    Route::post('/heartbeat', [SlotActivationController::class, 'heartbeat']);

    // Logout (delete token)
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);