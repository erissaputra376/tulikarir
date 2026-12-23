<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HarusAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->adalahAdmin(), 403, 'Halaman ini khusus admin.');

        return $next($request);
    }
}
