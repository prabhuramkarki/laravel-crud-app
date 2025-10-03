<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// API route to create a product
Route::post('api/products', [ProductController::class, 'store']);
