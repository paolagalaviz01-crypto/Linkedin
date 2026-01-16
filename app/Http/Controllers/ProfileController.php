<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Necesario para saber quién está logueado
use App\Models\User; // Necesitas el Modelo User
use App\Models\Mongo\MediaFile;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Muestra la página de perfil del usuario logueado.
     */
    public function index()
    {
        $user = auth()->user()->load([
            'experiences',
            'skills',
            'educations',
            'profile'
        ]);

        $avatar = MediaFile::where('user_id', $user->id)
            ->where('type', 'avatar')
            ->latest()
            ->first();

        $cover = MediaFile::where('user_id', $user->id)
            ->where('type', 'cover')
            ->latest()
            ->first();

        // 👥 SUGERENCIAS REALES
        $suggestions = User::where('id', '!=', $user->id)
            ->whereDoesntHave('sentInvitations', function ($q) use ($user) {
                $q->where('sender_id', $user->id);
            })
            ->whereDoesntHave('receivedInvitations', function ($q) use ($user) {
                $q->where('receiver_id', $user->id);
            })
            ->limit(5)
            ->get();

        return view('perfil', [
            'user' => $user,
            'avatarUrl' => $avatar ? asset('storage/' . $avatar->path) : null,
            'coverUrl'  => $cover ? asset('storage/' . $cover->path) : null,
            'suggestions' => $suggestions
        ]);
    }


    public function updateAbout(Request $request)
{
    $request->validate([
        'about' => 'nullable|string|max:2000',
    ]);

    $profile = auth()->user()->profile;

    if (!$profile) {
        $profile = auth()->user()->profile()->create();
    }

    $profile->about = $request->about;
    $profile->save();

    return response()->json(['ok' => true]);
}

    public function updateCover(Request $request)
{
        $request->validate([
            'cover' => 'required|image|max:5120',
        ]);

        $user = auth()->user();

        /** 1️⃣ Buscar banner anterior */
        $oldCover = MediaFile::where('user_id', $user->id)
            ->where('type', 'cover')
            ->latest()
            ->first();

        /** 2️⃣ Borrar archivo anterior */
        if ($oldCover && Storage::disk('public')->exists($oldCover->path)) {
            Storage::disk('public')->delete($oldCover->path);
        }

        /** 3️⃣ Borrar documento Mongo */
        if ($oldCover) {
            $oldCover->delete();
        }

        /** 4️⃣ Guardar nuevo banner */
        $path = $request->file('cover')
            ->store("covers/{$user->id}", 'public');

        $media = MediaFile::create([
            'user_id' => $user->id,
            'type' => 'cover',
            'context' => 'profile',
            'path' => $path,
            'mime' => $request->file('cover')->getMimeType(),
            'size' => $request->file('cover')->getSize(),
        ]);

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'company' => 'required',
            'start_date' => 'required|date',
        ]);

        auth()->user()->experiences()->create($request->all());

        return response()->json(['success' => true]);
    }

    public function updateContact(Request $request)
{
    $data = $request->validate([
        'phone_number' => 'nullable|string|max:30',
        'address' => 'nullable|string|max:255',
        'birth_month' => 'nullable|string|max:20',
        'birth_day' => 'nullable|integer|min:1|max:31',
        'birth_visibility' => 'required|in:private,connections,public',
    ]);

    // Guardar teléfono en USERS
    if (array_key_exists('phone_number', $data)) {
        auth()->user()->update([
            'phone_number' => $data['phone_number']
        ]);
    }

    // Guardar resto en PROFILE
    $profile = auth()->user()->profile ?? auth()->user()->profile()->create([]);

    $profile->update([
        'address' => $data['address'] ?? null,
        'birth_month' => $data['birth_month'] ?? null,
        'birth_day' => $data['birth_day'] ?? null,
        'birth_visibility' => $data['birth_visibility'],
    ]);

    return response()->json(['success' => true]);
}

public function updateLanguage(Request $request)
{
    $this->authorize('update', auth()->user()->profile ?? auth()->user());

    $request->validate([
        'profile_language' => 'required|string|max:50'
    ]);

    $profile = auth()->user()->profile ?? auth()->user()->profile()->create([]);

    $profile->update([
        'profile_language' => $request->profile_language
    ]);

    return response()->json(['success' => true]);
}

public function updateEducation(Request $request)
{
    auth()->user()->update(
        $request->only(['career','institution'])
    );

    return response()->json(['ok' => true]);
}

}