<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/product/{id}', [ShopController::class, 'product'])->name('product');
Route::get('/about', [ShopController::class, 'about'])->name('about');
Route::get('/saved', [ShopController::class, 'saved'])->name('saved');
Route::post('/saved/{id}', [ShopController::class, 'toggleSaved'])->name('saved.toggle');

Route::get('/login', [ShopController::class, 'loginForm'])->name('login');
Route::post('/login', [ShopController::class, 'login'])->name('login.submit');
Route::get('/register', [ShopController::class, 'registerForm'])->name('register');
Route::post('/register', [ShopController::class, 'register'])->name('register.submit');
Route::post('/logout', [ShopController::class, 'logout'])->name('logout');
