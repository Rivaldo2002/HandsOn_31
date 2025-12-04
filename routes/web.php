<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {

    Route::resource('products', ProductController::class);

    Route::get('/categories', [CategoryController::class, 'index']);

    Route::get('/orders', [OrderController::class, 'index']);
});
