<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\DashboardController;


// 1. الصفحة الرئيسية (المتجر) - لازم تكون '/' فقط والاسم games.index
Route::get('/', [GameController::class, 'index'])->name('games.index');

// 2. صفحة السلة - لازم يكون مسارها '/cart' واسمها 'cart'
Route::get('/games/{id}', [GameController::class, 'show'])->name('games.show');

// 3. لوحة التحكم (الداشبورد)
Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

// 4. حفظ اللعبة الجديدة
Route::post('/games/store', [DashboardController::class, 'store'])->name('games.store');
Route::get('/add-to-cart/{id}', [GameController::class, 'addToCart'])->name('add.to.cart');

Route::get('/cart', [GameController::class, 'cart'])->name('cart');
Route::post('/remove-from-cart', [GameController::class, 'remove'])->name('remove.from.cart');
Route::post('/update-cart', [GameController::class, 'updateCart'])->name('update.cart');
Route::get('/shopping-cart', [GameController::class, 'cart'])->name('cart');
Route::get('/add-to-cart/{id}', [GameController::class, 'addToCart'])->name('add.to.cart');