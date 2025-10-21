<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User; // 👈 Cambiado a User

class AutentificacionControler extends Controller
{
    /**
     * Muestra la vista de login.
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Inicia sesión del usuario.
     */
    public function login(Request $request)
    {
        // Validación de campos
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Buscar usuario por email
        $usuario = User::where('email', $request->email)->first();

        // Validar credenciales
        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return back()->withErrors(['email' => 'Credenciales incorrectas.']);
        }

        // Verificar si el usuario está bloqueado
        if ($usuario->status === 'blocked') {
            return back()->withErrors(['email' => 'Tu cuenta está bloqueada. Contacta con soporte.']);
        }

         // Revisar status
    if ($usuario->status === 'suspended') {
        return back()->withErrors(['email' => 'Su cuenta ha sido suspendida']);
                
    }
    

        // Guardar datos en sesión
        Session::put('user_id', $usuario->id);
        Session::put('role', $usuario->role);
        Session::put('nombre', $usuario->name);
        Session::put('status', $usuario->status);

        // Redirigir según rol
        switch ($usuario->role) {
            case 'admin':
                return redirect()->route('admin.inicioadmin');
            case 'company':
                return redirect()->route('company.dashboard');
            default:
                return redirect()->route('home');
        }
    }

    /**
     * Cierra sesión del usuario.
     */
    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
