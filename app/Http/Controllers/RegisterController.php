<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:usuarios,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Usuario::create([
            'name' => $request->name,
            'email' => $request->email,
            // Hash the password even if your DB field is varchar
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', '¡Registro exitoso!');
    }
}