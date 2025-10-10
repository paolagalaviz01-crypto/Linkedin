<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class AutentificacionControler extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required'
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->contraseña)) {
            return back()->withErrors(['correo' => 'Credenciales incorrectas.']);
        }

        // Guardar sesión manualmente
        session(['usuario_id' => $usuario->id, 'es_admin' => $usuario->es_admin]);

        // Crear token de sesión
        Session::put('usuario_id', $usuario->id);
        Session::put('es_admin', $usuario->es_admin);

        // Redirigir según tipo
        if ($usuario->es_admin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
