<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CheckoutPaymentController;
use App\Http\Controllers\CheckoutSuccessController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Authentication Routes (Login/Register)
Auth::routes();

// Home/Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

// The Shop / Catalog (Using your existing ProductController)
Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/details/{id}', [DetailController::class, 'index'])->name('shop.details');

// Protected Routes (Must be logged in to access)
Route::middleware(['auth'])->group(function () {

    // Cart Management
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::put('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart/add/{id}', [CartController::class, 'addToCartFromStore'])->name('cart.addfromstorepage');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout & Loyalty Points Logic
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/points', [CheckoutController::class, 'points'])->name('checkout.points');

    // ADD THIS LINE HERE:
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Payment & Success
    Route::post('/checkout/payment/{payment}/1', [CheckoutPaymentController::class, 'index'])->name('checkout.stripe');
    Route::get('/checkout/success/{id}', [CheckoutSuccessController::class, 'index'])->name('checkout.success');
});
