<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Rute Autentikasi //
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Pengunjung (Katalog, Keranjang & Checkout) //
Route::middleware('auth')->group(function () {
    Route::get('/katalog', [ShopController::class, 'katalog']);
    Route::get('/cart', [ShopController::class, 'cart']);
    Route::post('/cart/add/{id}', [ShopController::class, 'addToCart']);
    Route::delete('/cart/remove/{id}', [ShopController::class, 'removeFromCart']);
    Route::post('/checkout', [ShopController::class, 'checkout']);

 // Rute Profil Pengguna (Admin & Pengunjung) //
    Route::get('/profil', [ProfileController::class, 'edit']);
    Route::put('/profil', [ProfileController::class, 'update']);
});

// Rute Admin (Kelola Buku) //
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('books', BookController::class)->except(['show']);
    Route::get('/transactions', [BookController::class, 'transactions']);

    
});
