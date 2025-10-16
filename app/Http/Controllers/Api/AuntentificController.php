<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuntentificController extends Controller
{
    public function logout(Request $request)
    {
        // Invalida toda la sesión
        Session::flush();

        // Responder con JSON
        return response()->json([
            'message' => 'Sesión cerrada correctamente',
            'status' => true
        ], 200);
    }
}
