<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);