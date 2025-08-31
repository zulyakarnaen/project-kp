<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Pastikan user sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Cek apakah role user sesuai dengan yang dibutuhkan
        if ($user->role !== $role) {
            // Redirect ke dashboard sesuai role user
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'pimpinan':
                    return redirect()->route('dashboard.pimpinan');
                case 'pegawai':
                    return redirect()->route('dashboard.pegawai');
                default:
                    abort(403, 'Unauthorized access');
            }
        }

        return $next($request);
    }
}