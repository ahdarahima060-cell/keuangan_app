<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika yang login adalah admin, izinkan lewat
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin (berarti staff), tolak dan kembalikan ke halaman utama
        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini!');
    }
}