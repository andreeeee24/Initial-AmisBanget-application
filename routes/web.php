<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register.store');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('shop.index'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/orders/{order}/payment-proof', [ShopController::class, 'paymentProof'])->name('orders.payment-proof');

    Route::middleware('role:customer')->group(function () {
        Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
        Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
        Route::post('/cart/{product}', [ShopController::class, 'addToCart'])->name('cart.add');
        Route::get('/cart', [ShopController::class, 'cart'])->name('cart.index');
        Route::patch('/cart/{cart}', [ShopController::class, 'updateCart'])->name('cart.update');
        Route::delete('/cart/{cart}', [ShopController::class, 'removeCart'])->name('cart.remove');
        Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
        Route::post('/checkout/payment', [ShopController::class, 'startPayment'])->name('checkout.payment');
        Route::get('/checkout/payment', [ShopController::class, 'payment'])->name('checkout.payment.show');
        Route::post('/checkout', [ShopController::class, 'placeOrder'])->name('checkout.store');
        Route::get('/orders', [ShopController::class, 'orders'])->name('orders.index');
        Route::get('/orders/{order}', [ShopController::class, 'showOrder'])->name('orders.show');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::patch('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });
});
