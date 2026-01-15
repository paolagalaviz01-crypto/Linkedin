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
    $request->validate([
        'email' => 'required',
        'password' => 'required'
    ]);

    $loginInput = $request->email;
    $usuario = null;

    if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
        $usuario = User::where('email', $loginInput)->first();
    }

    if (!$usuario) {
        $telInput = preg_replace('/\D/', '', $loginInput);

        $usuario = User::whereNotNull('phone_verified_at')
            ->get()
            ->first(function ($user) use ($telInput) {
                return substr(preg_replace('/\D/', '', $user->phone_number), -10) === $telInput;
            });

        if (!$usuario) {
            return back()->withErrors([
                'email' => 'No hay registro del número ingresado o no está verificado. Pruebe con su correo.',
            ])->withInput();
        }
    }

    if (!Hash::check($request->password, $usuario->password)) {
        return back()->withErrors(['email' => 'Credenciales incorrectas.'])->withInput();
    }

    if ($usuario->status === 'blocked') {
        return back()->withErrors(['email' => 'Tu cuenta está bloqueada. Contacta con soporte.']);
    }

    if ($usuario->status === 'suspended') {
        return back()->withErrors(['email' => 'Su cuenta ha sido suspendida']);
    }

    // ✅ Autenticar correctamente con Laravel
    Auth::login($usuario);
    $request->session()->regenerate();

    // Guardar info adicional (opcional)
    Session::put('role', $usuario->role);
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



    public function logout(Request $request)
    {
        Auth::logout();                 // 🔥 CIERRA AUTH
        $request->session()->invalidate(); // 🔥 invalida sesión
        $request->session()->regenerateToken(); // 🔥 seguridad CSRF

        return redirect()->route('login');
    }

}
