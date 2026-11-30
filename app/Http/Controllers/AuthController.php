<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses otentikasi login
    public function authenticate(Request $request)
    {
        // Validasi input berdasarkan NIK
        $credentials = $request->validate([ 
            'nik' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Percobaan login
        if (Auth::attempt($credentials)) { 
            $request->session()->regenerate();
            
            // Redirect berdasarkan role pengguna
            if (Auth::user()->role === 'admin') { 
                return redirect('/admin/dashboard'); 
            }
            
            return redirect()->intended('karyawan/dashboard'); 
        }

        // Jika gagal
        return back()->withErrors([
            'nik' => 'NIK atau password yang diberikan tidak cocok dengan data kami.',
        ])->onlyInput('nik');
    }

    // Menangani proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}
