<?php

use App\Http\Controllers\API\ArtisanController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BookingController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\MessageController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\VendorController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::get('/artisans', [ArtisanController::class, 'index']);
    Route::get('/artisans/nearby', [ArtisanController::class, 'nearby']);
    Route::get('/artisans/{artisan}', [ArtisanController::class, 'show']);
    Route::get('/artisans/{artisan}/services', [ServiceController::class, 'index']);

    Route::get('/vendors', [VendorController::class, 'index']);
    Route::get('/vendors/{vendor}', [VendorController::class, 'show']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);

    Route::get('/posts', [PostController::class, 'index']);
    Route::get('/posts/{post}', [PostController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });

        Route::get('/profile', [ProfileController::class, 'show']);
        Route::patch('/profile', [ProfileController::class, 'update']);

        Route::post('/services', [ServiceController::class, 'store']);
        Route::patch('/services/{service}', [ServiceController::class, 'update']);
        Route::delete('/services/{service}', [ServiceController::class, 'destroy']);

        Route::post('/products', [ProductController::class, 'store']);
        Route::patch('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/add', [CartController::class, 'add']);
        Route::patch('/cart/items/{cartItem}', [CartController::class, 'update']);
        Route::delete('/cart/items/{cartItem}', [CartController::class, 'remove']);
        Route::post('/cart/checkout', [CartController::class, 'checkout']);

        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus']);

        Route::post('/posts', [PostController::class, 'store'])->middleware('role:artisan,vendor,admin');
        Route::delete('/posts/{post}', [PostController::class, 'destroy']);
        Route::post('/posts/{post}/like', [PostController::class, 'like']);
        Route::delete('/posts/{post}/like', [PostController::class, 'unlike']);
        Route::post('/posts/{post}/favorite', [PostController::class, 'favorite']);
        Route::delete('/posts/{post}/favorite', [PostController::class, 'unfavorite']);
        Route::post('/posts/{post}/comments', [PostController::class, 'comment']);
        Route::post('/posts/{post}/share', [PostController::class, 'share'])->middleware('role:artisan,vendor,admin');

        Route::get('/messages/{user}', [MessageController::class, 'thread']);
        Route::post('/messages/{user}', [MessageController::class, 'send']);
        Route::post('/messages/{user}/read', [MessageController::class, 'markRead']);
    });
});
