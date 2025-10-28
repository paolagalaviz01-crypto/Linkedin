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
        'email' => 'required', // puede ser email o teléfono
        'password' => 'required'
    ]);

    $loginInput = $request->email; // email o teléfono ingresado por el usuario
    $usuario = null;

    // Primero intentar buscar por email
    if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
        $usuario = User::where('email', $loginInput)->first();
    }

    // Si no se encontró por email, buscar por teléfono
    if (!$usuario) {
        // Limpiar el input, dejando solo números
        $telInput = preg_replace('/\D/', '', $loginInput);

        $usuario = User::whereNotNull('phone_verified_at') // solo usuarios con teléfono verificado
            ->get()
            ->first(function ($user) use ($telInput) {
                // Comparar los últimos 10 dígitos del número en BD
                return substr(preg_replace('/\D/', '', $user->phone_number), -10) === $telInput;
            });

        // Si no se encontró ningún usuario
        if (!$usuario) {
            return back()->withErrors([
                'email' => 'No hay registro del número ingresado o no está verificado. Pruebe con su correo.',
            ])->withInput();
        }
    }

    // Validar contraseña
    if (!Hash::check($request->password, $usuario->password)) {
        return back()->withErrors(['email' => 'Credenciales incorrectas.'])->withInput();
    }

    // Verificar si el usuario está bloqueado
    if ($usuario->status === 'blocked') {
        return back()->withErrors(['email' => 'Tu cuenta está bloqueada. Contacta con soporte.']);
    }

    // Verificar si está suspendido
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
