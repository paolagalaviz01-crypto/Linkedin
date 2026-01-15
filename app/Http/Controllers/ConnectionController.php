<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ConnectionController extends Controller
{
    // 🔹 Lista de contactos
    public function connections()
    {
        $userId = Auth::id();

        // 1. Invitaciones aceptadas donde participo
        $accepted = Invitation::where('status', 'accepted')
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->orWhere('receiver_id', $userId);
            })
            ->get();

        // 2. Obtener IDs de MIS contactos
        $contactIds = $accepted->map(function ($inv) use ($userId) {
            return $inv->sender_id == $userId
                ? $inv->receiver_id
                : $inv->sender_id;
        });

        // 3. Usuarios conectados
        $connections = User::whereIn('id', $contactIds)->get();

        // 4. Contador
        $connectionsCount = $connections->count();

        return view('connections', compact('connections', 'connectionsCount'));
    }
}
