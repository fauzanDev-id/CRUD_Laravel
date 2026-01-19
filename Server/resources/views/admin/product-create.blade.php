@extends('layouts.app')

@section('content')
<div class="p-6 max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Add Product</h1>

    <form method="POST" action="/admin/products" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-2">Name</label>
            <input name="name" placeholder="Product name" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-2">Price</label>
            <input name="price" placeholder="Price" type="number" step="0.01" class="w-full border p-2 rounded" required>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-2">Stock</label>
            <input name="stock" placeholder="Stock" type="number" class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-2">Description</label>
            <textarea name="description" placeholder="Description" class="w-full border p-2 rounded"></textarea>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
        <a href="/admin/products" class="ml-2 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Cancel</a>
    </form>
</div>
@endsection
