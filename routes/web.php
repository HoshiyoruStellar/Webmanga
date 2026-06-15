<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

// Frontend Login Routes
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'loginFrontend')->name('login');
    Route::post('/login', 'authenticateFrontend')->name('login.attempt');
    Route::get('/register', 'registerFrontend')->name('register');
    Route::post('/register', 'storeFrontend')->name('register.store');
    Route::post('/logout', 'logoutFrontend')->name('logout');
});

// Backend Login Routes
Route::controller(LoginController::class)->group(function () {
    Route::get('backend/login', 'loginBackend')->name('backend.login');
    Route::post('backend/login', 'authenticateBackend')->name('backend.login.attempt');
    Route::post('backend/logout', 'logoutBackend')->name('backend.logout');
});

require __DIR__.'/user.php';
require __DIR__.'/admin.php';