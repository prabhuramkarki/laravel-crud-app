<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// API route to get all products
Route::get('products', [ProductController::class, 'index']);

// API route to create a product
Route::post('products', [ProductController::class, 'store']);
