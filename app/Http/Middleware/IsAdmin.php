<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika yang login BUKAN admin, tendang mereka ke halaman Error 403!
        if (auth()->user()->role !== 'admin') {
            abort(403, 'AKSES DITOLAK: Halaman ini khusus Administrator Kampus!');
        }

        // Jika dia Admin, persilakan lewat
        return $next($request);
    }
}
