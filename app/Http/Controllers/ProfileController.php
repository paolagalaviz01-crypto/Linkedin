<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Necesario para saber quién está logueado
use App\Models\User; // Necesitas el Modelo User

class ProfileController extends Controller
{
    /**
     * Muestra la página de perfil del usuario logueado.
     */
    public function index()
    {
        // 1.usuario logueado.
        $user = Auth::user();

        // 2. Cargar todas las relaciones necesarias para el perfil 
        // evita el problema N+1.
        $user->load([
            'profile',       // Información pública (1:1)
            'experiences',   // Historial laboral (1:N)
            'posts'          // Publicaciones del usuario (1:N)
        ]);

        // 3. Devolver la vista y pasar el objeto $user completo.
        return view('perfil', [
            'user' => $user
        ]);
    }
}