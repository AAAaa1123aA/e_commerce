<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('products', ProductController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('permission:view cart')->group(function () {
        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/add', [CartController::class, 'store']);
    });

    Route::middleware('permission:checkout')->group(function () {
        Route::post('/checkout', [CartController::class, 'checkout']);
    });

    Route::middleware('permission:process payment')->group(function () {
        Route::post('/payment/intent', [PaymentController::class, 'createPaymentIntent']);
    });
});

Route::middleware(['auth:sanctum', 'permission:manage products'])->group(function () {
    Route::apiResource('products', ProductController::class)->except(['index', 'show']);
});

Route::middleware(['auth:sanctum', 'permission:view activity'])->group(function () {
    Route::get('/activity', [ActivityController::class, 'index']);
});
