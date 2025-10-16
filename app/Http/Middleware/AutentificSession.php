<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class AutentificSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica si hay un usuario autenticado en sesión
        if (!Session::has('user_id')) { 
            return redirect('/login')->withErrors([
                'error' => 'Debes iniciar sesión para acceder a esta sección.'
            ]);
        }

        return $next($request);
    }
}
