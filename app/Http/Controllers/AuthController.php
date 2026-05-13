<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function authenticate(Request $request)
    {
        // validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // cek login
        if (Auth::attempt($credentials)) {

            // regenerate session
            $request->session()->regenerate();

            // admin
            if (Auth::user()->role == 'admin') {
                return redirect('/dashboard');
            }

            // petugas
            if (Auth::user()->role == 'petugas') {
                return redirect('/dashboard');
            }

            // fallback
            return redirect('/login');
        }

        // gagal login
        return back()->with('error', 'Email atau password salah');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        // logout user
        Auth::logout();

        // hapus session
        $request->session()->invalidate();

        // regenerate csrf token
        $request->session()->regenerateToken();

        // kembali ke login
        return redirect('/login');
    }
}
