<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
Route::get('/addproduct', function () {
    return view('addproduct');
});
// Route::get('/products', function () {
//     return view('products');
// });
// route to add product
Route::post('/addproduct', [ProductController::class, 'addproduct']);


// route to list the products
Route::get('/products', [ProductController::class, 'listproduct']);

