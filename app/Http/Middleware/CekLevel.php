<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLevel
{
    /** Dipakai di route, misalnya level:admin. */
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        abort_unless(in_array($request->user()->level, $levels, true), 403, 'Anda tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
