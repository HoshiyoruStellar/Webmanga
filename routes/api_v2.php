<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\OrderApiController;

// API V2 Routes (dengan fitur baru)
Route::prefix('v2')->name('v2.')->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderApiController::class, 'show'])->name('orders.show');
    Route::post('/orders', [OrderApiController::class, 'store'])->name('orders.store');
    Route::put('/orders/{order}', [OrderApiController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [OrderApiController::class, 'destroy'])->name('orders.destroy');
});
