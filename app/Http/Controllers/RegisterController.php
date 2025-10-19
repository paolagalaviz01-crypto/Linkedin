<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // 👈 Cambiado a User
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Muestra la vista de registro.
     */
    public function show()
    {
        return view('register');
    }

    /**
     * Registra un nuevo usuario.
     */
    public function register(Request $request)
    {
        // Validación de campos
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email', // 👈 Cambiado a users
            'password' => 'required|min:6|confirmed',
        ]);

        // Crear usuario
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // 👈 Se encripta la contraseña
            'role' => 'member',   // 👈 Rol por defecto
            'status' => 'active', // 👈 Estado por defecto
        ]);

        return redirect('/login')->with('success', '¡Registro exitoso!');
    }
}
