<?php

// Import Laravel
require 'bootstrap/app.php';

use App\Models\User;
use App\Models\Product;

// Get all users
echo "=== USERS IN DATABASE ===\n\n";
$users = User::all();
foreach ($users as $user) {
    echo "ID: {$user->id} | Name: {$user->name} | Email: {$user->email} | Role: {$user->role}\n";
}

echo "\n=== PRODUCTS IN DATABASE ===\n\n";
$products = Product::limit(5)->get();
echo "Showing first 5 products:\n";
foreach ($products as $product) {
    echo "ID: {$product->id} | Name: {$product->name} | Price: {$product->price} | Stock: {$product->stock}\n";
}

echo "\nTotal Users: " . User::count() . "\n";
echo "Total Products: " . Product::count() . "\n";
