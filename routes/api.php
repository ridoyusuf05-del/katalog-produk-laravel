<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;

// Auth routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::post('logout',  [AuthController::class, 'logout']);
        Route::get('me',       [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});

// Category & Product routes
Route::middleware('auth:api')->group(function () {
    Route::apiResource('categories', CategoryController::class)
         ->withoutMiddlewareFor(['index', 'show'], 'auth:api');
    Route::apiResource('products', ProductController::class)
         ->withoutMiddlewareFor(['index', 'show'], 'auth:api');
});

Route::get('products/image/{filename}', [ProductController::class, 'showImage']);