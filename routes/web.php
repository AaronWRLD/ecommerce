<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatbotController;

// Authentication Routes (Login, Register, Password Reset)
Auth::routes();

// ==========================================
// 1. PUBLIC ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');
Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/details/{id}', [DetailController::class, 'index'])->name('shop.details');

// ==========================================
// 2. CHATBOT ROUTE
// ==========================================
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');

// ==========================================
// 3. PROTECTED ROUTES (Must be logged in)
// ==========================================
Route::middleware(['auth'])->group(function () {

    // User Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // 🚨 ADDED: Fixes the 'Route cart.store not defined' error
    Route::post('/cart/store', [CartController::class, 'addToCartFromStore'])->name('cart.store');

    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/add/{id}', [CartController::class, 'addToCartFromStore'])->name('cart.addfromstorepage');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // ==========================================
    // 4. ADMIN ROUTES (Must pass isAdmin Middleware)
    // ==========================================
    Route::prefix('admin')->middleware('isAdmin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/ledger', [AdminController::class, 'ledgerIndex'])->name('admin.ledger');
        Route::get('/products', [AdminController::class, 'productsIndex'])->name('admin.products.index');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
        Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('admin.products.store');
        Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
        Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
        Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    });
});
