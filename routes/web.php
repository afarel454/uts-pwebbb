<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Route untuk login
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::post('/login', [PageController::class, 'processLogin'])->name('login.process');

// Route untuk dashboard
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

// Route untuk pengelolaan
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');

// Route untuk profile
Route::get('/profile', [PageController::class, 'profile'])->name('profile');

// Route default redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});
