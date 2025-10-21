<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // ✅ Esto es necesario

class UsuarioController extends Controller
{
    // Actualizar status
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:active,suspended,blocked',
    ]);

    $user = User::findOrFail($id);
    $user->status = $request->status;
    $user->save();

    return redirect()->back()->with('success', 'Estado del usuario actualizado correctamente.');
}

// Eliminar usuario
public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'Usuario eliminado correctamente.');
}

// Editar usuario
public function edit($id)
{
    $user = User::findOrFail($id);
    return view('admin.users.edit', compact('user'));
}

}
