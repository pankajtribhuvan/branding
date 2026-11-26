<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerAuthController;

// Public routes
Route::prefix('customer')->group(function () {
    Route::post('/login', [CustomerAuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->prefix('customer')->group(function () {
    Route::get('/profile', [CustomerAuthController::class, 'profile']);

    Route::get('/subscription-status', [
        CustomerAuthController::class,
        'subscriptionStatus'
    ]);
    
    Route::post('/logout', [CustomerAuthController::class, 'logout']);
});
