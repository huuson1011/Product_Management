<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Dashboard
Route::get('/', [ProductController::class, 'dashboard']);

// CRUD Sản phẩm
Route::resource('products', ProductController::class);