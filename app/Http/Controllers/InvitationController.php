<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Connection;
use Illuminate\Support\Facades\Auth;

class InvitationController extends Controller
{
    public function enviar($id)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $senderId = Auth::id();

        if ($senderId == $id) {
            return response()->json(['message' => 'No puedes invitarte a ti mismo'], 400);
        }

        // Ya conectados
        $yaConectado = Connection::where(function ($q) use ($senderId, $id) {
                $q->where('user_id', $senderId)
                  ->where('connection_id', $id);
            })
            ->orWhere(function ($q) use ($senderId, $id) {
                $q->where('user_id', $id)
                  ->where('connection_id', $senderId);
            })
            ->exists();

        if ($yaConectado) {
            return response()->json(['message' => 'Ya estás conectado con este usuario'], 409);
        }

        // Invitación duplicada
        $existe = Invitation::where('sender_id', $senderId)
            ->where('receiver_id', $id)
            ->where('status', 'pending')
            ->exists();

        if ($existe) {
            return response()->json(['message' => 'Invitación ya enviada'], 409);
        }

        Invitation::create([
            'sender_id' => $senderId,
            'receiver_id' => $id,
            'status' => 'pending'
        ]);

        return response()->json(['ok' => true]);
    }

    public function aceptar($id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $inv = Invitation::findOrFail($id);

        if ($inv->receiver_id !== auth()->id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        if ($inv->status !== 'pending') {
            return response()->json(['error' => 'Invitación ya procesada'], 409);
        }

        $inv->update(['status' => 'accepted']);

        Connection::firstOrCreate([
            'user_id' => $inv->sender_id,
            'connection_id' => $inv->receiver_id,
        ]);

        Connection::firstOrCreate([
            'user_id' => $inv->receiver_id,
            'connection_id' => $inv->sender_id,
        ]);

        return response()->json(['ok' => true]);
    }

    public function ignorar($id)
    {
        Invitation::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    public function retirar($id)
    {
        Invitation::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }
}
