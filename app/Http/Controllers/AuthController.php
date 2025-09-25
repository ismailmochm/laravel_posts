<?php

namespace App\Http\Controllers;

use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // tampilkan form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // tampilkan form register
    public function showRegister()
    {
        return view('auth.register');
    }


    // Methods for user authentication (login, register, logout) would go here
    public function login(Request $request)
    {
        try {
            $user = User::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                // simpan data user ke session manual
                session(['user_id' => $user->id]);
                return redirect('/posts')->with('success', 'Login successful');
            }

            return back()->withErrors(['email' => 'Email atau password salah']);
        } catch (\Exception $e) {
            return redirect('/login')->with('error', $e->getMessage());
        }
    }

    public function register(Request $request)
    {
        try {
            // validasi input
            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed',
            ]);

            // simpan user baru
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password), // hash password
            ]);

            // simpan session manual
            session(['user_id' => $user->id]);

            event(new UserRegistered($user));

            return redirect('/posts')->with('success', 'Register successful');
        } catch (\Exception $e) {
            return redirect('/register')->with('error', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // session()->forget(['user_id', 'user_name']);
        return redirect('/')->with('success', 'Logout berhasil');
    }
}
