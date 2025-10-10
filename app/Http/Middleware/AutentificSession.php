<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AutentificSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('usuario_id')) {
            return redirect('/login')->withErrors(['error' => 'Debes iniciar sesión.']);
        }

        return $next($request);
    }
}
