<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-8">
                <h1 class="text-xl font-bold">CRUD System</h1>
                @if(session('token'))
                    <div class="flex gap-6 text-sm">
                        @if(session('role') === 'admin')
                            <a href="/admin/dashboard" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                            <a href="/admin/products" class="text-gray-700 hover:text-blue-600">Manage Products</a>
                        @else
                            <a href="/user/dashboard" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                            <a href="/products" class="text-gray-700 hover:text-blue-600">Products</a>
                        @endif
                    </div>
                @endif
            </div>
            <div class="flex items-center gap-4">
                @if(session('token'))
                    <span class="text-sm text-gray-700">
                        {{ session('user.name') ?? 'User' }} ({{ session('role') }})
                    </span>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button class="text-red-600 hover:text-red-800 text-sm">Logout</button>
                    </form>
                @else
                    <a href="/login" class="text-blue-600 hover:text-blue-800">Login</a>
                @endif
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-white shadow mt-8">
        <div class="container mx-auto px-4 py-4 text-center text-gray-600 text-sm">
            <p>&copy; 2026 CRUD UAS System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
