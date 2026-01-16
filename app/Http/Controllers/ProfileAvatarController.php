<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Mongo\MediaFile;

class ProfileAvatarController extends Controller
{
    public function store(Request $request)
{
        $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        $user = auth()->user();
        $file = $request->file('avatar');

        /** 1️⃣ Buscar avatar anterior */
        $oldAvatar = MediaFile::where('user_id', $user->id)
            ->where('type', 'avatar')
            ->latest()
            ->first();

        /** 2️⃣ Borrar archivo físico anterior */
        if ($oldAvatar && Storage::disk('public')->exists($oldAvatar->path)) {
            Storage::disk('public')->delete($oldAvatar->path);
        }

        /** 3️⃣ Borrar documento Mongo anterior */
        if ($oldAvatar) {
            $oldAvatar->delete();
        }

        /** 4️⃣ Guardar nuevo archivo */
        $path = $file->store("avatars/{$user->id}", 'public');

        /** 5️⃣ Guardar metadata en Mongo */
        $media = MediaFile::create([
            'user_id' => $user->id,
            'type' => 'avatar',
            'context' => 'profile',
            'path' => $path,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }
}
