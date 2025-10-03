<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
Route::get('/addproduct', function () {
    return view('addproduct');
});
Route::get('/products', function () {
    return view('products');
});


Route::post('/addproduct', [ProductController::class, 'addproduct']);
