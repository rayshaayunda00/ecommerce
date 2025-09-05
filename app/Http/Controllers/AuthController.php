<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            // keamanan: regenerate session
            $request->session()->regenerate();

            // dapatkan role user
            $role = Auth::user()->role;

            // (opsional) simpan role ke session untuk akses cepat
            session(['role' => $role]);

            // redirect berdasarkan role
            if ($role === 'admin') {
                return redirect()->intended('/dashboard/admin');
            }

            return redirect()->intended('/dashboard/user');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
