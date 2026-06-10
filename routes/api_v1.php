<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\OrderApiController;

// API V1 Routes
Route::prefix('v1')->name('v1.')->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderApiController::class, 'show'])->name('orders.show');
    Route::post('/orders', [OrderApiController::class, 'store'])->name('orders.store');
});
