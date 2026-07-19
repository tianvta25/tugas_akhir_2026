<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek 1: Harus sudah login
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cek 2: Harus admin (is_admin = true)
        // User yang login via Google punya is_admin = false (default)
        // sehingga mereka TIDAK BISA masuk dashboard
        if (!auth()->user()->is_admin) {
            // Logout paksa user Google yang nyasar ke sini
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akses ditolak. Halaman ini khusus untuk Admin.');
        }

        return $next($request);
    }
}
