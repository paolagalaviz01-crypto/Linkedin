<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Invitation;
use App\Models\Connection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MiRedController extends Controller
{
    public function index()
{
    $user_id = Auth::id();

    // Solicitudes pendientes
    $recibidas = Invitation::where('receiver_id', $user_id)
                            ->where('status', 'pending')
                            ->with('sender')
                            ->orderBy('created_at', 'desc')
                            ->get();

    $enviadas = Invitation::where('sender_id', $user_id)
                            ->where('status', 'pending')
                            ->with('receiver')
                            ->orderBy('created_at', 'desc')
                            ->get();

    // -------------------------
    // Conexiones aceptadas
    // -------------------------
    $connections = Invitation::where('status', 'accepted')
        ->where(function($q) use ($user_id) {
            $q->where('sender_id', $user_id)
              ->orWhere('receiver_id', $user_id);
        })
        ->get();

    $connectionsCount = $connections->count();

    // Obtener los usuarios conectados (excluyendo el mismo usuario)
    $connectionsUsers = User::whereIn('id', $connections->flatMap(function($inv) use ($user_id) {
        return [$inv->sender_id, $inv->receiver_id];
    })->filter(fn($id) => $id != $user_id))
    ->get();

    return view('mired', [
        'recibidas' => $recibidas,
        'enviadas' => $enviadas,
        'connectionsCount' => $connectionsCount,
        'connections' => $connectionsUsers
    ]);
}


   public function gestionarInvitaciones()
    {
        $user_id = auth()->id();

        $recibidas = Invitation::where('receiver_id', $user_id)
                            ->where('status', 'pending')
                            ->with('sender')
                            ->get();

        $enviadas = Invitation::where('sender_id', $user_id)
                            ->where('status', 'pending')
                            ->with('receiver')
                            ->get();

        return view('gestionarInvitaciones', [
            'recibidas' => $recibidas,
            'enviadas' => $enviadas,
            'active' => 'todas'
        ]);
    }


   public function buscar(Request $request)
{
    if (!auth()->check()) {
        return response()->json([], 401);
    }

    try {
        $usuarioId = auth()->id();
        $query = trim($request->query('q'));

        /*
        |--------------------------------------------------------------------------
        | 1. Conexiones existentes (ya son contactos)
        |--------------------------------------------------------------------------
        */
        $contactos = Connection::where('user_id', $usuarioId)
            ->pluck('connection_id')
            ->merge(
                Connection::where('connection_id', $usuarioId)
                    ->pluck('user_id')
            )
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 2. Invitaciones pendientes (enviadas y recibidas)
        |--------------------------------------------------------------------------
        | Ajusta los nombres si tus columnas difieren
        */
        $enviadas = Invitation::where('sender_id', $usuarioId)
            ->pluck('receiver_id');

        $recibidas = Invitation::where('receiver_id', $usuarioId)
            ->pluck('sender_id');

        /*
        |--------------------------------------------------------------------------
        | 3. IDs bloqueados (no deben aparecer en búsqueda)
        |--------------------------------------------------------------------------
        */
        $idsBloqueados = $contactos
            ->merge($enviadas)
            ->merge($recibidas)
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 4. Búsqueda de usuarios
        |--------------------------------------------------------------------------
        */
        $usuarios = User::where('id', '!=', $usuarioId)
            ->whereNotIn('id', $idsBloqueados)
            ->when($query && strlen($query) >= 2, function ($q) use ($query) {
                $q->where(function ($qq) use ($query) {
                    $qq->where('name', 'ILIKE', "%{$query}%")
                       ->orWhere('lastname', 'ILIKE', "%{$query}%");
                });
            })
            ->limit(10)
            ->get([
                'id',
                'name',
                'lastname',
                'last_position',
                'work_institution',
                'institution'
            ]);

        return response()->json(
            $usuarios->map(fn ($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'lastname' => $u->lastname,
                'position' => $u->last_position ?? '',
                'company' => $u->work_institution ?? '',
                'school' => $u->institution ?? '',
            ])
        );

    } catch (\Throwable $e) {
        return response()->json([
            'error' => true,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
        ], 500);
    }
}





    public function recibidas()
    {
        $user_id = Auth::id();

        $recibidas = Invitation::where('receiver_id', $user_id)
            ->where('status', 'pending')
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->get();

        $enviadas = Invitation::where('sender_id', $user_id)
            ->where('status', 'pending')
            ->with('receiver')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('gestionarinvitaciones', compact('recibidas', 'enviadas'));
    }



    public function enviadas()
    {
        $user_id = Auth::id();

        $recibidas = Invitation::where('receiver_id', $user_id)
            ->where('status', 'pending')
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->get();

        $enviadas = Invitation::where('sender_id', $user_id)
            ->where('status', 'pending')
            ->with('receiver')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('gestionarinvitaciones', compact('recibidas', 'enviadas'));
    }


    public function retirar($id)
    {
        $inv = Invitation::findOrFail($id);

        // Asegurarse de que el usuario actual es el propietario
        if ($inv->sender_id != Auth::id()) {
            abort(403);
        }

        $inv->delete();

        return back()->with('success', 'Invitación retirada');
    }


  

    public function getTiempoAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }


    public function connections()
{
    $userId = auth()->id();

    // 1. Obtener IDs de conexiones aceptadas
    $connectionsIds = Invitation::where('status', 'accepted')
        ->where(function($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->orWhere('receiver_id', $userId);
        })
        ->get()
        ->map(function($inv) use ($userId) {
            // devolver siempre el ID del otro usuario
            return $inv->sender_id == $userId ? $inv->receiver_id : $inv->sender_id;
        })
        ->unique()
        ->values();

    // 2. Traer los datos de los usuarios conectados
    $connections = User::whereIn('id', $connectionsIds)->get();

    // 3. Agregar la fecha de conexión para cada usuario
    $connections->map(function($user) use ($userId) {
        $inv = Invitation::where('status', 'accepted')
            ->where(function($q) use ($userId, $user) {
                $q->where('sender_id', $userId)
                  ->where('receiver_id', $user->id)
                  ->orWhere(function($qq) use ($userId, $user) {
                      $qq->where('receiver_id', $userId)
                         ->where('sender_id', $user->id);
                  });
            })
            ->first();

        $user->connected_at = $inv ? $inv->updated_at : null;
        return $user;
    });

    $connectionsCount = $connections->count();

    return view('connections', compact('connections', 'connectionsCount'));
}


}


