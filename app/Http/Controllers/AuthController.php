<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('authentication.login');
    }

    // Memproses login Admin dan Kasir
    public function login(Request $request)
    {
        // Memvalidasi email dan password
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Memeriksa kecocokan email dan password
        if (Auth::attempt($credentials)) {

            // Memeriksa apakah akun sudah aktif
            if (!Auth::user()->is_active) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun belum disetujui oleh Admin.'
                ]);
            }

            // Memperbarui session setelah login berhasil
            $request->session()->regenerate();

            // Mengarahkan pengguna sesuai role
            if (Auth::user()->role == 'admin') {
                return redirect('/admin/dashboard');
            }

            return redirect('/kasir/dashboard');
        }

        // Menampilkan pesan jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.'
        ])->onlyInput('email');
    }

    // Menampilkan halaman registrasi Kasir
    public function showRegister()
    {
        return view('authentication.register');
    }

    // Memproses pendaftaran akun Kasir
    public function register(Request $request)
    {
        // Memvalidasi data registrasi
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed'
        ]);

        // Menyimpan akun baru ke database
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'kasir',
            'is_active' => false
        ]);

        // Mengarahkan kembali ke login setelah registrasi
        return redirect('/login')->with(
            'success',
            'Registrasi berhasil. Silakan tunggu persetujuan Admin.'
        );
    }

    // Memproses logout pengguna
    public function logout(Request $request)
    {
        Auth::logout();

        // Mengakhiri session pengguna
        $request->session()->invalidate();

        // Membuat token session baru
        $request->session()->regenerateToken();

        return redirect('/login')->with(
            'success',
            'Kamu berhasil logout.'
        );
    }
}
