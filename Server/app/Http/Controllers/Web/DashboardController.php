<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();
        
        // Last 5 products
        $latestProducts = Product::latest()->limit(5)->get();
        
        // Last 5 users
        $latestUsers = User::latest()->limit(5)->get();

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
            'adminUsers' => $adminUsers,
            'regularUsers' => $regularUsers,
            'latestProducts' => $latestProducts,
            'latestUsers' => $latestUsers
        ]);
    }

    public function userDashboard()
    {
        $userEmail = session('user')['email'] ?? session('user.email');
        $user = User::where('email', $userEmail)->first();
        
        // Get stats
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<', 5)->count();
        
        return view('user.dashboard', [
            'user' => $user,
            'totalProducts' => $totalProducts,
            'lowStockProducts' => $lowStockProducts
        ]);
    }
}
