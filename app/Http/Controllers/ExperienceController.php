<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Experience;

class ExperienceController extends Controller
{
    /**
     * Guardar una nueva experiencia
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:100',
            'company'     => 'required|string|max:100',
            'description' => 'nullable|string|max:2000',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        $experience = auth()->user()
            ->experiences()
            ->create($data);

        return response()->json($experience);
    }

    /**
     * Eliminar experiencia
     */
    public function destroy($id)
    {
        auth()->user()
            ->experiences()
            ->where('id', $id)
            ->delete();

        return response()->json(['ok' => true]);
    }
}
