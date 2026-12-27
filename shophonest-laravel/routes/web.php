<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// These pages are built in later steps. Until then they show "coming soon".
Route::get('/search', [PageController::class, 'comingSoon'])->name('search');
Route::get('/saved', [PageController::class, 'comingSoon'])->name('saved');
Route::get('/about', [PageController::class, 'comingSoon'])->name('about');
Route::get('/login', [PageController::class, 'comingSoon'])->name('login');
