<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutentificSession
{
    public function handle(Request $request, Closure $next)
    {
        // ❌ Evitar bucle en login o registro
        if (
            $request->is('/') || 
            $request->is('login') || 
             $request->is('login/*') || 
             $request->is('register*')
            ) {
             return $next($request);
}


        // ✅ Si no hay usuario autenticado, redirige al login
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'error' => 'Debes iniciar sesión para acceder a esta sección.'
            ]);
        }

        // ✅ Si está autenticado, continuar
        return $next($request);
    }
}
