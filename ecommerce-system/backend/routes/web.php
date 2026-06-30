<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;

Route::get('/', function () {
    // Redirect to the Vue frontend or a landing page
    return 'Welcome to the API. Your frontend is on a different URL.';
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Future Admin Dashboard Route (protected)
    Route::get('/dashboard', function() { return 'Welcome, Admin!'; })->middleware('auth')->name('dashboard');
});
