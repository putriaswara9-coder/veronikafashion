<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // =====================
    // HALAMAN LOGIN
    // =====================
    public function login()
    {
        return view('auth.login');
    }

    // =====================
    // HALAMAN REGISTER
    // =====================
    public function register()
    {
        return view('auth.register');
    }

    // =====================
    // REGISTER USER
    // =====================
    public function registerPost(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string',
            'address' => 'nullable|string'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => 'customer'
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    // =====================
    // LOGIN SYSTEM (ADMIN / CUSTOMER)
    // =====================
    public function loginPost(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // ADMIN MASUK DASHBOARD
            if ($user->role === 'admin') {
                return redirect('/dashboard');
            }

            // CUSTOMER MASUK SHOP
            return redirect('/shop');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}