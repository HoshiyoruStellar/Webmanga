<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;

Route::middleware('auth')->prefix('backend')->name('backend.')->group(function () {
    Route::get('/beranda', [BerandaController::class, 'berandaBackend'])->name('beranda');
    Route::post('/order/update-status/{orderId}', [BerandaController::class, 'updateOrderStatus'])->name('order.update-status');
    Route::resource('user', UserController::class);
    Route::resource('order', OrderController::class);
});

