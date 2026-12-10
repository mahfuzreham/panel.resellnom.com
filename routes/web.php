<?php

use App\\Http\\Controllers\\AuthController;
use App\\Http\\Controllers\\DashboardController;
use App\\Http\\Controllers\\OrderController;
use App\\Http\\Controllers\\ProductController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::middleware('auth')->group(function (): void {
    Route::get('/products/{product}/order', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/products/{product}/order', [OrderController::class, 'store'])->name('orders.store');
});
