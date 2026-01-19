@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Admin Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome, {{ session('user.name') ?? 'Admin' }}</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-blue-100">Total Products</p>
                    <p class="text-4xl font-bold">{{ $totalProducts }}</p>
                </div>
                <div class="text-6xl opacity-20">📦</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-green-100">Total Users</p>
                    <p class="text-4xl font-bold">{{ $totalUsers }}</p>
                </div>
                <div class="text-6xl opacity-20">👥</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-purple-100">Admin Users</p>
                    <p class="text-4xl font-bold">{{ $adminUsers }}</p>
                </div>
                <div class="text-6xl opacity-20">👔</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-orange-100">Regular Users</p>
                    <p class="text-4xl font-bold">{{ $regularUsers }}</p>
                </div>
                <div class="text-6xl opacity-20">🧑</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <a href="/admin/products/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
            + Add New Product
        </a>
        <a href="/admin/products" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition">
            Manage Products
        </a>
        <a href="/logout" onclick="return confirm('Logout?')" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition">
            Logout
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Latest Products -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Latest Products</h2>
            
            @if($latestProducts->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Name</th>
                                <th class="px-4 py-2 text-left">Price</th>
                                <th class="px-4 py-2 text-left">Stock</th>
                                <th class="px-4 py-2 text-left">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestProducts as $product)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-2 font-semibold">{{ $product->name }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->stock < 5 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-gray-500 text-xs">{{ $product->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="/admin/products" class="text-blue-600 hover:underline text-sm mt-4 inline-block">View all products →</a>
            @else
                <p class="text-gray-500 text-center py-8">No products yet. <a href="/admin/products/create" class="text-blue-600">Create one</a></p>
            @endif
        </div>

        <!-- Latest Users -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Latest Users</h2>
            
            @if($latestUsers->count() > 0)
                <div class="space-y-3">
                    @foreach($latestUsers as $user)
                    <div class="border-b pb-3 last:border-b-0">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Joined {{ $user->created_at->diffForHumans() }}</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No users yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
