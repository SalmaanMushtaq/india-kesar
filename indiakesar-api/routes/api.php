<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// ─── Razorpay Webhook ─────────────────────────────────────────────────────────
Route::post('/webhook/razorpay', [WebhookController::class, 'handle']);

// ─── Public ───────────────────────────────────────────────────────────────────
Route::post('/auth/sign-in', [AuthController::class, 'signIn']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/gallery/{galleryItem}', [GalleryController::class, 'show']);

Route::post('/checkout', [CheckoutController::class, 'store']);
Route::post('/checkout/confirm', [CheckoutController::class, 'confirm']);

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'is.admin'])->group(function () {

    // Auth
    Route::post('/auth/sign-out', [AuthController::class, 'signOut']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

    // Orders
    Route::get('/admin/orders', [OrderController::class, 'index']);
    Route::put('/admin/orders', [OrderController::class, 'update']);

    // Products
// Products
    Route::get('/admin/products', [ProductController::class, 'adminIndex']);
    Route::post('/admin/products', [ProductController::class, 'store']);
    Route::post('/admin/products/{product}/update', [ProductController::class, 'update']); // ADD
    Route::put('/admin/products/{product}', [ProductController::class, 'update']);
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy']);

    // Gallery
    Route::post('/admin/gallery', [GalleryController::class, 'store']);
    Route::post('/admin/gallery/{galleryItem}/update', [GalleryController::class, 'update']);
    Route::delete('/admin/gallery/{galleryItem}', [GalleryController::class, 'destroy']);

});
