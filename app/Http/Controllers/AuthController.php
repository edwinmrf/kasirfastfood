<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('authentication.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'kasir'], true)) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Role akun tidak dikenali.',
            ]);
        }

        if ($user->role === 'kasir' && $user->status === 'pending') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Akun Kasir Anda masih menunggu persetujuan Admin.',
            ]);
        }

        if (
            ! $user->is_active ||
            ($user->role === 'kasir' && $user->status !== 'active')
        ) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
            ]);
        }

        $request->session()->regenerate();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

        return redirect()->intended('/kasir/dashboard');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('authentication.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'kasir',
            'is_active' => false,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil! Silakan tunggu persetujuan Admin.'
            );
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
