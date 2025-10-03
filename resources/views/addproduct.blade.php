<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Add Product</title>
</head>
<body class="bg-gradient-to-br from-gray-100 via-white to-gray-200 min-h-screen flex items-center justify-center">

<div class="max-w-2xl w-full bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
    <!-- Title -->
    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center tracking-tight">
        Add New Product
    </h2>

    <!-- Show validation errors -->
    @if ($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-600 border border-red-200 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Product Add Form -->
    <form action="/addproduct" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Product Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700">Product Name</label>
            <input type="text" name="name" id="name"
                class="p-4 mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 focus:ring-opacity-50 transition placeholder-gray-400"
                placeholder="Enter product name" required>
        </div>

        <!-- Product Description -->
        <div>
            <label for="description" class="block text-sm font-semibold text-gray-700">Description</label>
            <textarea name="description" id="description" rows="4"
                class="p-4 mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 placeholder-gray-400 transition"
                placeholder="Write product details..."></textarea>
        </div>

        <!-- Product Price & Stock (2 columns layout) -->
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="price" class="block text-sm font-semibold text-gray-700">Price ($)</label>
                <input type="number" name="price" id="price" step="0.01"
                    class="p-4 mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition placeholder-gray-400"
                    placeholder="0.00" required>
            </div>
            <div>
                <label for="stock" class="block text-sm font-semibold text-gray-700">Stock</label>
                <input type="number" name="stock" id="stock"
                    class="p-4 mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition placeholder-gray-400"
                    placeholder="Quantity" required>
            </div>
        </div>

        <!-- Product Category -->
        <div>
            <label for="category_id" class="block text-sm font-semibold text-gray-700">Category</label>
            <select name="category_id" id="category_id"
                class="p-4 mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-300 transition" required>
                <option value="">Select Category</option>
                <option value="">Electronics</option>
                <option value="">Clothing</option>
                <option value="">Accessories</option>
            </select>
        </div>

        <!-- Product Image -->
        <div>
            <label for="image" class="block text-sm font-semibold text-gray-700">Product Image</label>
            <input type="file" name="image" id="image"
                class="p-4 mt-2 block w-full text-sm text-gray-600 border border-gray-200 rounded-xl cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-300">
        </div>

        <!-- Submit Button -->
        <div class="flex justify-center">
            <button type="submit"
                class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow-md hover:bg-indigo-700 hover:scale-105 transform transition-all focus:outline-none focus:ring-4 focus:ring-indigo-300">
                Add Product
            </button>
        </div>
    </form>
</div>

</body>
</html>
