<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');

Route::prefix('login')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('auth.login');
    Route::post('send', [AuthController::class, 'send'])->name('auth.send');
});

Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'show'])->name('cart.show');
    Route::post('add', [CartController::class, 'add'])->name('cart.add');
    Route::post('update', [CartController::class, 'update'])->name('cart.update');
    Route::post('remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply');
    Route::post('checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});
