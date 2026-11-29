<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArtController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SseController;
use Illuminate\Support\Facades\Route;

/* ---------- Phan he B: San pham (cong khai) ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware('etag')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
});
Route::get('/art/variant/{variant}.svg', [ArtController::class, 'variant'])->name('art.variant');

/* ---------- Phan he C: Gio hang (Session, khong can dang nhap) ---------- */
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{variant}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{variant}', [CartController::class, 'destroy'])->name('cart.destroy');

/* ---------- Phan he A: Tai khoan ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/sse/orders', [SseController::class, 'orders'])->name('sse.orders');
});

/* ---------- Quan tri (bao ve boi middleware admin) ---------- */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/lock', [Admin\UserController::class, 'toggleLock'])->name('users.lock');

    Route::resource('brands', Admin\BrandController::class)->except('show');
    Route::resource('categories', Admin\CategoryController::class)->except('show');

    Route::resource('products', Admin\ProductController::class)->except(['show', 'destroy']);
    Route::patch('/products/{product}/toggle', [Admin\ProductController::class, 'toggle'])->name('products.toggle');
    Route::post('/products/{product}/variants', [Admin\VariantController::class, 'store'])->name('variants.store');
    Route::put('/variants/{variant}', [Admin\VariantController::class, 'update'])->name('variants.update');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/cancel', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [Admin\InventoryController::class, 'store'])->name('inventory.store');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');

    Route::resource('banners', Admin\BannerController::class)->except('show');
    Route::patch('/banners/{banner}/toggle', [Admin\BannerController::class, 'toggle'])->name('banners.toggle');
    Route::patch('/banners/{banner}/move', [Admin\BannerController::class, 'move'])->name('banners.move');
});
