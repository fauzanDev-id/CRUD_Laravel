@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Browse Products</h1>
        <p class="text-gray-600 mt-2">Total Products: <span class="font-bold">{{ count($products) }}</span></p>
    </div>

    @if(count($products) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden">
            <!-- Image Placeholder -->
            <div class="bg-gradient-to-br from-blue-400 to-purple-500 h-48 flex items-center justify-center">
                <div class="text-6xl">📦</div>
            </div>

            <!-- Product Info -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ $product->name }}</h3>
                
                <!-- Price -->
                <div class="mb-4">
                    <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>

                <!-- Stock Status -->
                <div class="mb-4">
                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $product->stock < 5 ? 'bg-red-100 text-red-800' : ($product->stock < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                        {{ $product->stock }} in stock
                    </span>
                </div>

                <!-- Description -->
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ $product->description ?? 'No description available' }}
                </p>

                <!-- Date -->
                <p class="text-xs text-gray-400 mb-4">Added: {{ $product->created_at->format('d M Y') }}</p>

                <!-- Action Button -->
                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                    Add to Cart
                </button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-12 text-center">
        <p class="text-gray-600 text-lg mb-4">📦 No products available yet</p>
        <p class="text-gray-500">Please check back later for new products</p>
    </div>
    @endif
</div>
@endsection
