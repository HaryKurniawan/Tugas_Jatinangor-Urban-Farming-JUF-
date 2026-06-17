<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])->onlyInput('email');
        }

        Auth::login($user);

        return $this->redirectByRole();
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|min:9',
            'password' => 'required|string|min:6|confirmed',
            'customer_type' => 'required|in:Reguler,Katering,Mitra',
            'address' => 'nullable|string',
            'subdistrict' => 'nullable|string',
            'city' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'customer_type' => $request->customer_type,
            'address' => $request->address,
            'subdistrict' => $request->subdistrict ?? 'Jatinangor',
            'city' => $request->city ?? 'Sumedang',
            'role' => 'Pelanggan',
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di JUF.');
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function redirectByRole()
    {
        $user = Auth::user();

        return match($user->role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Pemilik' => redirect()->route('owner.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
