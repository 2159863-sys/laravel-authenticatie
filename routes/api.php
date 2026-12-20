<?php

use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\RegisterController;
use Illuminate\Support\Facades\Route;

// openbaar: een token krijg je via register of login
Route::controller(RegisterController::class)->group(function () {
    Route::post('/register', 'register')->name('api.register');
    Route::post('/login', 'login')->name('api.login');
});

// alleen met een geldig token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [RegisterController::class, 'logout'])->name('api.logout');
    Route::apiResource('products', ProductController::class);
});
