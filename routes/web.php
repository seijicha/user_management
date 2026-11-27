<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root URL to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Registration routes
Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// Login routes
Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

// Protected homepage
Route::middleware('auth')->group(function () {
    Route::get('/index', [UserController::class, 'index'])
        ->name('users.index');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
