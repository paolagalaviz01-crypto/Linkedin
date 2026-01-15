<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    public function enviar($id)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $senderId = Auth::id();

        // 🛑 No invitarse a sí mismo
        if ($senderId == $id) {
            return response()->json(['message' => 'No puedes invitarte a ti mismo'], 400);
        }

        // 🛑 Usuario destino existe
        if (!User::where('id', $id)->exists()) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // 🛑 Ya existe relación (pending o accepted) en cualquier dirección
        $existe = Invitation::where(function ($q) use ($senderId, $id) {
                $q->where('sender_id', $senderId)
                  ->where('receiver_id', $id);
            })
            ->orWhere(function ($q) use ($senderId, $id) {
                $q->where('sender_id', $id)
                  ->where('receiver_id', $senderId);
            })
            ->exists();

        if ($existe) {
            return response()->json(['message' => 'Ya existe una invitación o conexión'], 409);
        }

        // ✅ Crear invitación
        Invitation::create([
            'sender_id'   => $senderId,
            'receiver_id' => $id,
            'status'      => 'pending',
        ]);

        return response()->json(['ok' => true]);
    }

    public function aceptar($id)
    {
        $inv = Invitation::findOrFail($id);

        if ($inv->receiver_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        if ($inv->status !== 'pending') {
            return response()->json(['error' => 'Invitación ya procesada'], 409);
        }

        // ✅ Aceptar = conexión
        $inv->update(['status' => 'accepted']);

        return response()->json(['ok' => true]);
    }

    public function ignorar($id)
    {
        Invitation::where('id', $id)
            ->where('receiver_id', Auth::id())
            ->delete();

        return response()->json(['ok' => true]);
    }

    public function retirar($id)
    {
        Invitation::where('id', $id)
            ->where('sender_id', Auth::id())
            ->delete();

        return response()->json(['ok' => true]);
    }
}
