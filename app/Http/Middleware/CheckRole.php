<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    // Memeriksa hak akses pengguna berdasarkan role
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role !== $role) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        if (
            ! $user->is_active ||
            ($user->role === 'kasir' && $user->status !== 'active')
        ) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
                ]);
        }

        return $next($request);
    }
}
