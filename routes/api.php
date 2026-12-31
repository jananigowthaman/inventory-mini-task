<?php

use App\Http\Controllers\Api\CustomerOrderApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::post('/orders', [OrderApiController::class, 'store'])->name('api.orders.store');
Route::get('/customers/orders', [CustomerOrderApiController::class, 'index'])->name('api.customers.orders');
Route::get('/products/low-stock', [ProductApiController::class, 'lowStock'])->name('api.products.low-stock');
