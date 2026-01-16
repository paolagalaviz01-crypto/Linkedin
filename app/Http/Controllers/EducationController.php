<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'institution' => 'required|string|max:150',
            'degree' => 'nullable|string|max:100',
            'field' => 'nullable|string|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $education = auth()->user()->educations()->create($data);

        return response()->json($education);
    }
}
