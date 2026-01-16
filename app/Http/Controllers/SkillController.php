<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;

class SkillController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50'
        ]);

        $skill = auth()->user()->skills()->create([
            'name' => $request->name
        ]);

        return response()->json($skill);
    }

    public function destroy($id)
    {
        auth()->user()
            ->skills()
            ->where('id', $id)
            ->delete();

        return response()->json(['ok' => true]);
    }
}
