@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">User Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome back, {{ session('user.name') ?? 'User' }}!</p>
    </div>

    <!-- User Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
            <p class="text-blue-100 text-sm">Name</p>
            <p class="text-2xl font-bold">{{ $user->name ?? 'User' }}</p>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
            <p class="text-green-100 text-sm">Email</p>
            <p class="text-lg font-bold break-all">{{ $user->email ?? 'N/A' }}</p>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
            <p class="text-purple-100 text-sm">Role</p>
            <p class="text-2xl font-bold capitalize">{{ $user->role ?? 'User' }}</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Products Available</p>
                    <p class="text-4xl font-bold text-blue-600">{{ $totalProducts }}</p>
                </div>
                <div class="text-6xl opacity-10">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Low Stock Products</p>
                    <p class="text-4xl font-bold text-orange-600">{{ $lowStockProducts }}</p>
                </div>
                <div class="text-6xl opacity-10">⚠️</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold mb-4">What would you like to do?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="/products" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition text-center">
                Browse All Products
            </a>
            <a href="/user/dashboard" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition text-center">
                Refresh Dashboard
            </a>
            <form method="POST" action="/logout" class="inline w-full">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition w-full">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Account Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Account Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border-l-4 border-blue-600 pl-4">
                <p class="text-gray-600 text-sm">Full Name</p>
                <p class="text-lg font-semibold">{{ $user->name ?? 'N/A' }}</p>
            </div>
            <div class="border-l-4 border-green-600 pl-4">
                <p class="text-gray-600 text-sm">Email Address</p>
                <p class="text-lg font-semibold">{{ $user->email ?? 'N/A' }}</p>
            </div>
            <div class="border-l-4 border-purple-600 pl-4">
                <p class="text-gray-600 text-sm">Account Status</p>
                <p class="text-lg font-semibold text-green-600">✓ Active</p>
            </div>
            <div class="border-l-4 border-orange-600 pl-4">
                <p class="text-gray-600 text-sm">Member Since</p>
                <p class="text-lg font-semibold">{{ $user->created_at->format('d M Y') ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
