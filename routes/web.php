<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => 'Beranda sementara')->name('shop.index');
Route::get('/keranjang', fn () => 'Cart')->name('cart.index');
Route::get('/pesanan', fn () => 'Pesanan')->name('orders.index');
Route::get('/admin', fn () => 'Admin dashboard')->name('admin.dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');