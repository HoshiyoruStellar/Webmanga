<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;

Route::prefix('v1')->name('v1.')->group(function () {
    Route::controller(ShopController::class)->group(function () {
        Route::get('/shop', 'index')->name('shop');
        Route::get('/shop/{slug}', 'show')->name('shop.show');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart/add/{id}', 'add')->name('cart.add');
        Route::post('/cart/update/{id}', 'update')->name('cart.update');
        Route::post('/cart/remove/{id}', 'remove')->name('cart.remove');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::post('/checkout/process', 'processCheckout')->name('checkout.process');
        Route::get('/admin/orders', 'index')->middleware('auth')->name('admin.orders');
    });
});

Route::controller(CustomerController::class)->group(function () {
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/checkout', 'placeOrder')->name('checkout.place');

    Route::middleware('auth')->group(function () {
        Route::get('/promo', 'promo')->name('promo');
        Route::get('/order-history', 'orderHistory')->name('order.history');
    });
});
