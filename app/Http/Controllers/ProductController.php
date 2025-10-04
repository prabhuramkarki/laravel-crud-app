<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Method for form submission (Blade form)
    public function addproduct(Request $req)
    {
        $product = new Product;
        $product->name = $req->name;
        $product->price = (string) $req->price;
        $product->description = $req->description ?? '';
        if ($req->filled('stock')) {
            $product->stock = (string) $req->stock;
        }
        $product->category = $req->category ?? $req->category ?? null;

        if ($req->hasFile('image')) {
            $path = $req->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();
        return redirect('/products'); // after adding, go to list page
    }

    // Method for API request (Postman, JSON)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required',
            'stock' => 'nullable',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product = new Product();
        $product->name = $validated['name'];
        $product->price = (string) $validated['price'];
        $product->description = $validated['description'] ?? '';
        if ($request->filled('stock')) {
            $product->stock = (string) $validated['stock'];
        }
        $product->category = $validated['category'] ?? null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product,
        ], 201);
    }

    // Method for showing all products (Blade view)
    public function listproduct()
    {
        $products = Product::latest()->get();
        return view('products', compact('products'));
    }

    // Method for API - Get all products (JSON)
    public function index()
    {
        $products = Product::latest()->get();

        return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $products,
            'count' => $products->count(),
        ], 200);
    }
}
