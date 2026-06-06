<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GalleryController;

// 1. Public Endpoints
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
Route::get('/gallery', [GalleryController::class, 'index']);

Route::post('/checkout', [CheckoutController::class, 'store']);
Route::post('/webhooks/razorpay', [WebhookController::class, 'handle']);

Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

// 2. Admin Protected Endpoints (Protected by JWT Middleware)
Route::middleware('verify.admin.token')->group(function () {
    Route::get('/admin/orders', [OrderController::class, 'index']);
    Route::put('/admin/orders', [OrderController::class, 'update']);
    
    // Product modifications
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // Gallery modifications
    Route::post('/gallery', [GalleryController::class, 'store']);
    Route::put('/gallery/{id}', [GalleryController::class, 'update']);
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy']);
});
