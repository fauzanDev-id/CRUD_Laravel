@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Manage Products</h1>
        <p class="text-gray-600 mt-2">Total Products: <span class="font-bold">{{ count($products) }}</span></p>
    </div>

    <div class="mb-6">
        <a href="/admin/products/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition inline-block">
            + Add New Product
        </a>
    </div>

    @if(count($products) > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Product Name</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Price</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Stock</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Description</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Created</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $product->stock < 5 ? 'bg-red-100 text-red-800' : ($product->stock < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-gray-600 text-sm line-clamp-2">{{ $product->description ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $product->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="/admin/products/{{ $product->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Edit</a>
                            <form method="POST" action="/admin/products/{{ $product->id }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-12 text-center">
        <p class="text-gray-600 text-lg mb-4">📦 No products found</p>
        <a href="/admin/products/create" class="text-blue-600 hover:underline font-semibold">Create your first product</a>
    </div>
    @endif
</div>
@endsection
