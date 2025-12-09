<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori', [HomeController::class, 'kategori'])->name('kategori');
Route::get('/promo', [HomeController::class, 'promo'])->name('promo');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/keranjang', [HomeController::class, 'keranjang'])->name('keranjang');
Route::get('/login', [HomeController::class, 'login'])->name('login');
