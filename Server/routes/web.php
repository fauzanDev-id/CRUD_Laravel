<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\DashboardController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth.session')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard']);
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard']);

    Route::get('/products', [ProductController::class, 'indexUser']);

    Route::middleware('admin')->group(function () {
        Route::get('/admin/products', [ProductController::class, 'index']);
        Route::get('/admin/products/create', [ProductController::class, 'create']);
        Route::post('/admin/products', [ProductController::class, 'store']);
        Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit']);
        Route::put('/admin/products/{id}', [ProductController::class, 'update']);
        Route::delete('/admin/products/{id}', [ProductController::class, 'destroy']);
    });
});
