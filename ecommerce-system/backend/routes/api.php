<?php

use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
Route::post('/register', [App\Http\Controllers\Api\RegisterController::class, 'register']);

// Product Routes
Route::get('/products', [App\Http\Controllers\Api\ProductController::class, 'index']);
Route::get('/products/{id}', [App\Http\Controllers\Api\ProductController::class, 'show']);
Route::post('/products', [App\Http\Controllers\Api\ProductController::class, 'store'])->middleware('auth:sanctum');
Route::put('/products/{id}', [App\Http\Controllers\Api\ProductController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/products/{id}', [App\Http\Controllers\Api\ProductController::class, 'destroy'])->middleware('auth:sanctum');
Route::get('/product/{id}', [App\Http\Controllers\Api\ProductDetailController::class, 'show']);

// Category Routes
Route::get('/categories', [App\Http\Controllers\Api\CategoryController::class, 'index']);
Route::get('/categories/{id}', [App\Http\Controllers\Api\CategoryController::class, 'show']);
Route::post('/categories', [App\Http\Controllers\Api\CategoryController::class, 'store'])->middleware('auth:sanctum');
Route::put('/categories/{id}', [App\Http\Controllers\Api\CategoryController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/categories/{id}', [App\Http\Controllers\Api\CategoryController::class, 'destroy'])->middleware('auth:sanctum');

// Olfactory Family Routes
Route::get('/olfactory-families', [App\Http\Controllers\Api\OlfactoryFamilyController::class, 'index']);
Route::get('/olfactory-families/{id}', [App\Http\Controllers\Api\OlfactoryFamilyController::class, 'show']);
Route::post('/olfactory-families', [App\Http\Controllers\Api\OlfactoryFamilyController::class, 'store'])->middleware('auth:sanctum');
Route::put('/olfactory-families/{id}', [App\Http\Controllers\Api\OlfactoryFamilyController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/olfactory-families/{id}', [App\Http\Controllers\Api\OlfactoryFamilyController::class, 'destroy'])->middleware('auth:sanctum');

// Shop Routes
Route::get('/shop', [App\Http\Controllers\Api\ShopController::class, 'index']);

// Home Routes
Route::get('/home', [App\Http\Controllers\Api\HomeController::class, 'index']);

// Protected Routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Cart Routes
    Route::get('/carts', [App\Http\Controllers\Api\CartController::class, 'index']);
    Route::get('/carts/{id}', [App\Http\Controllers\Api\CartController::class, 'show']);

    // Order Routes
    Route::get('/orders', [App\Http\Controllers\Api\OrderController::class, 'index']);
    Route::get('/orders/{id}', [App\Http\Controllers\Api\OrderController::class, 'show']);
    Route::post('/orders', [App\Http\Controllers\Api\OrderController::class, 'store']);
    Route::put('/orders/{id}', [App\Http\Controllers\Api\OrderController::class, 'update']);
    Route::put('/orders/{id}/status', [App\Http\Controllers\Api\OrderController::class, 'updateStatus']);
    Route::delete('/orders/{id}', [App\Http\Controllers\Api\OrderController::class, 'destroy']);

    // Profile Routes
    Route::get('/profiles', [App\Http\Controllers\Api\ProfileController::class, 'index']);
    Route::get('/profiles/{id}', [App\Http\Controllers\Api\ProfileController::class, 'show']);

    // Review Routes
    Route::get('/reviews', [App\Http\Controllers\Api\ReviewController::class, 'index']);
    Route::get('/reviews/{id}', [App\Http\Controllers\Api\ReviewController::class, 'show']);
    Route::post('/reviews', [App\Http\Controllers\Api\ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [App\Http\Controllers\Api\ReviewController::class, 'update']);
    Route::put('/reviews/{id}/approve', [App\Http\Controllers\Api\ReviewController::class, 'approve'])->middleware('can:admin');
    Route::put('/reviews/{id}/reject', [App\Http\Controllers\Api\ReviewController::class, 'reject'])->middleware('can:admin');
    Route::delete('/reviews/{id}', [App\Http\Controllers\Api\ReviewController::class, 'destroy']);

    // Wishlist Routes
    Route::get('/wishlists', [App\Http\Controllers\Api\WishlistController::class, 'index']);
    Route::get('/wishlists/{id}', [App\Http\Controllers\Api\WishlistController::class, 'show']);

    // Checkout Routes
    Route::get('/checkouts', [App\Http\Controllers\Api\CheckoutController::class, 'index']);
    Route::post('/checkouts', [App\Http\Controllers\Api\CheckoutController::class, 'store']);

    // Payment Routes
    Route::get('/payments', [App\Http\Controllers\Api\PaymentController::class, 'index']);
    Route::post('/payments', [App\Http\Controllers\Api\PaymentController::class, 'store']);

    // User Feature Routes
    Route::get('/user/dashboard', [App\Http\Controllers\Api\UserFeatureController::class, 'dashboard']);
    Route::get('/user/profile', [App\Http\Controllers\Api\UserFeatureController::class, 'profile']);
    Route::put('/user/profile', [App\Http\Controllers\Api\UserFeatureController::class, 'updateProfile']);

    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Api\AdminController::class, 'dashboard']);
        Route::get('/users', [App\Http\Controllers\Api\AdminController::class, 'users']);
        Route::get('/orders', [App\Http\Controllers\Api\AdminController::class, 'orders']);
        Route::delete('/users/{id}', [App\Http\Controllers\Api\AdminController::class, 'deleteUser']);
        Route::put('/orders/{id}/status', [App\Http\Controllers\Api\AdminController::class, 'updateOrderStatus']);
    });

    // User Management Routes (Admin only)
    Route::prefix('users')->middleware('can:admin')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\UserController::class, 'index']);
        Route::get('/{id}', [App\Http\Controllers\Api\UserController::class, 'show']);
        Route::post('/', [App\Http\Controllers\Api\UserController::class, 'store']);
        Route::put('/{id}', [App\Http\Controllers\Api\UserController::class, 'update']);
        Route::put('/{id}/role', [App\Http\Controllers\Api\UserController::class, 'updateRole']);
        Route::delete('/{id}', [App\Http\Controllers\Api\UserController::class, 'destroy']);
    });

    // Settings Routes (Admin only)
    Route::prefix('settings')->middleware('can:admin')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\SettingController::class, 'index']);
        Route::get('/group/{group}', [App\Http\Controllers\Api\SettingController::class, 'getByGroup']);
        Route::get('/{id}', [App\Http\Controllers\Api\SettingController::class, 'show']);
        Route::post('/', [App\Http\Controllers\Api\SettingController::class, 'store']);
        Route::put('/{id}', [App\Http\Controllers\Api\SettingController::class, 'update']);
        Route::delete('/{id}', [App\Http\Controllers\Api\SettingController::class, 'destroy']);
    });
});