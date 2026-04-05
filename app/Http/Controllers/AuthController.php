<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {

            $request->session()->regenerate();

            // ✅ ប្តូរពី /dashboard មក /admin/dashboard វិញដើម្បីឱ្យត្រូវជាមួយ web.php
            if (Auth::user()->is_admin == 1) {
                return redirect()->intended('/admin/dashboard')->with('success', 'Welcome Admin!');
            }

            // សម្រាប់ User ធម្មតាឱ្យទៅកាន់ទំព័រ Account
            return redirect()->intended('/account')->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials.'])
            ->withInput();
    }

    // Show Register Page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        // ✅ បង្កើត user ថ្មី (Default is_admin = 0)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => 0 
        ]);

        Auth::login($user);

        return redirect('/account')->with('success', 'Account created successfully!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // User Account Page
    public function account()
    {
        $user = Auth::user();

        // ប្រាកដថា User Model មានបក្សព័ន្ធ orders()
        $orders = $user->orders()
            ->latest()
            ->take(5)
            ->get();

        return view('auth.account', compact('user', 'orders'));
    }
}