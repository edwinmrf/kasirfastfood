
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
        // Memeriksa apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Memeriksa apakah role pengguna sesuai dengan halaman yang diakses
        if (Auth::user()->role != $role) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        // Mengizinkan pengguna melanjutkan ke halaman tujuan
        return $next($request);
    }
}
