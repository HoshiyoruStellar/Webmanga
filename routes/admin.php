<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

Route::middleware(['auth', 'admin'])->prefix('backend')->name('backend.')->group(function () {
    Route::get('/beranda', [BerandaController::class, 'berandaBackend'])->name('beranda');
    Route::get('/laporan/cetak', [BerandaController::class, 'cetakLaporan'])->name('laporan.cetak');
    Route::post('/order/update-status/{orderId}', [BerandaController::class, 'updateOrderStatus'])->name('order.update-status');
    Route::resource('user', UserController::class);
    Route::resource('product', ProductController::class);
    Route::resource('order', OrderController::class);
});

