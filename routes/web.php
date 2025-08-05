<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin Dashboard Routes
Route::get('/admin/orders', [App\Http\Controllers\AdminController::class, 'orderList'])->name('admin.orders');
Route::get('/admin/orders/export', [App\Http\Controllers\AdminController::class, 'exportOrders'])->name('admin.orders.export');
