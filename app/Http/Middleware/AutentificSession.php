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

        // ✅ Si no hay usuario autenticado
        if (!Auth::check()) {
            $url = $request->url();
            $path = $request->path();
            
            // Si es una solicitud API o AJAX, devolver JSON con error 401
            if ($request->expectsJson() || 
                $request->is('api/*') || 
                $path === 'buscar-usuarios' || 
                str_contains($url, 'buscar-usuarios') ||
                str_contains($url, '/invitar/') ||
                str_contains($url, '/aceptar/') ||
                str_contains($url, '/retirar/')
            ) {
                return response()->json([
                    'error' => 'No autenticado',
                    'message' => 'Debes iniciar sesión para acceder a esta sección.'
                ], 401);
            }
            
            // Para solicitudes web, redirigir al login
            return redirect()->route('login')->withErrors([
                'error' => 'Debes iniciar sesión para acceder a esta sección.'
            ]);
        }

        // ✅ Si está autenticado, continuar
        return $next($request);
    }
}
