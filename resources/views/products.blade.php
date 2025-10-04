<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Products</title>
</head>
<body class="bg-gray-100 min-h-screen p-8">

    <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">All Products</h1>

        <!-- Success message -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-50 text-green-600 border border-green-200 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Products Table -->
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200 text-left text-gray-700">
                    <th class="p-3">Image</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3">Category</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <span class="text-gray-400">No Image</span>
                            @endif
                        </td>
                        <td class="p-3 font-semibold">{{ $product->name }}</td>
                        <td class="p-3">{{ Str::limit($product->description, 50) }}</td>
                        <td class="p-3 text-green-600 font-bold">${{ number_format($product->price, 2) }}</td>
                        <td class="p-3">{{ $product->stock }}</td>
                        <td class="p-3">{{ $product->category_id }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
