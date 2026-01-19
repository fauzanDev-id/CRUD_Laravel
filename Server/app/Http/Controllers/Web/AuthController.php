<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (session('token')) {
            return redirect(session('role') === 'admin' ? '/admin/products' : '/user/dashboard');
        }
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function login(LoginRequest $request)
    {
        // Check if user exists
        $user = User::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Email or password is incorrect']);
        }

        // Create session
        session([
            'token' => 'web-' . $user->id . '-' . time(),
            'role'  => $user->role,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ]);

        // Redirect based on role
        return $user->role === 'admin'
            ? redirect('/admin/products')->with('success', 'Login successful')
            : redirect('/user/dashboard')->with('success', 'Login successful');
    }

    public function register(RegisterRequest $request)
    {
        // Check if email already exists
        if (User::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'Email already registered']);
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user'
        ]);

        // Auto login after registration
        session([
            'token' => 'web-' . $user->id . '-' . time(),
            'role'  => $user->role,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ]);

        return redirect($user->role === 'admin' ? '/admin/products' : '/user/dashboard')
            ->with('success', 'Registration successful');
    }

    public function logout(Request $request)
    {
        session()->forget(['token', 'role', 'user']);
        return redirect('/login')->with('success', 'Logged out successfully');
    }
}
