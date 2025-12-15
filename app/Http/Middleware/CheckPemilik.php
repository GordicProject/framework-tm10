<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPemilik
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (!session()->has('user_id')) {
            return redirect('/login')->with('error', 'Anda harus login terlebih dahulu');
        }

        // Cek apakah role user adalah Pemilik (case-insensitive)
        $userRole = strtolower(session('user_role_name'));
        
        if ($userRole !== 'pemilik') {
            return redirect('/home')->with('error', 'Anda tidak memiliki akses ke halaman Pemilik');
        }

        return $next($request);
    }
}
