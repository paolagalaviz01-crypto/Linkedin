<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ConnectionController extends Controller
{
    // Vista Mi Red
    public function mired()
    {
        $userId = Auth::id();

        $connectionsCount = Connection::where('user_id', $userId)->count();

        return view('mired', compact('connectionsCount'));
    }

    // Vista Connections (lista)
    public function connections()
    {
        $userId = Auth::id();

        $connections = User::whereIn(
            'id',
            Connection::where('user_id', $userId)->pluck('connection_id')
        )->get();

        return view('connections', compact('connections'));
    }
}
