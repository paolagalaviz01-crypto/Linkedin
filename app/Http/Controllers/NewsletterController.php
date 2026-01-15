<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Newsletter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsletterController extends Controller
{
    // Mostrar lista
    public function index()
    {
        $newsletters = Newsletter::where('user_id', Auth::id())->latest()->get();
    return view('newsletters', compact('newsletters'));

    }

    // Guardar una nueva
    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'title' => 'required|string|max:30',
            'frequency' => 'required|in:diaria,semanal,quincenal,mensual',
            'description' => 'required|string|max:118',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        
            // Verificar el límite de 5 newsletters
        if ($user->newsletters()->count() >= 5) {
            return back()->withErrors(['limit' => 'Has alcanzado el límite de 5 newsletters activas.']);
        }
        
        // Guardar imagen (si existe)
        $imagePath = $request->file('image')
        ? $request->file('image')->store('newsletters', 'public')
        : null;


        Newsletter::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'frequency' => $request->frequency,
            'description' => $request->description,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('newsletters.index')->with('success', 'Newsletter creada con éxito');
    }

    // Ver una newsletter específica
    public function show(Newsletter $newsletter)
    {
        
        return view('moreOfNewsletter', compact('newsletter'));
    }

    // Editar
    public function update(Request $request, Newsletter $newsletter)
    {
        

        $request->validate([
            'title' => 'required|string|max:30',
            'frequency' => 'required|in:diaria,semanal,quincenal,mensual',
            'description' => 'required|string|max:118',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($newsletter->image_path) {
                Storage::disk('public')->delete($newsletter->image_path);
            }
            $newsletter->image_path = $request->file('image')->store('newsletters', 'public');
        }

        $newsletter->update($request->only(['title', 'frequency', 'description']));
        return redirect()->route('newsletters.show', $newsletter)->with('success', 'Newsletter actualizada');
    }

    // Eliminar
    public function destroy(Newsletter $newsletter)
    {
        
        if ($newsletter->image_path) {
            Storage::disk('public')->delete($newsletter->image_path);
        }
        $newsletter->delete();
        return redirect()->route('newsletters.index')->with('success', 'Newsletter eliminada');
    }

    

}
