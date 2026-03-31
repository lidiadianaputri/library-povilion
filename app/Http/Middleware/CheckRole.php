<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah user sudah login
        if (!session()->has('role')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek role user
        $userRole = session('role');

        // Jika role tidak sesuai
        if ($role === 'admin' && !in_array($userRole, ['admin', 'petugas'])) {
            return redirect('/user/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        if ($role === 'peminjam' && in_array($userRole, ['admin', 'petugas'])) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        return $next($request);
    }
}
