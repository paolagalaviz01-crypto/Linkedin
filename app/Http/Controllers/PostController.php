<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\Mongo\PostMedia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Comment;



class PostController extends Controller
{
    public function store(Request $request)
{
    // Validación
    $request->validate([
        'content' => 'nullable|string|max:1000',
        'media.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov|max:102400',
    ]);

    DB::beginTransaction();

    try {
        // Crear post en PostgreSQL
        $post = Post::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
            'visibility' => 'public',
        ]);

        $mediaSaved = [];

        // Subir archivos y guardar en MongoDB
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {

                // Guardar archivo en storage/public/posts
                $path = $file->store('posts', 'public');

                // Guardar referencia en Mongo
                $media = \App\Models\Mongo\PostMedia::create([
                    'post_id' => (string)$post->id,  // ID de Postgres como string
                    'type' => str_contains($file->getMimeType(), 'video') ? 'video' : 'image',
                    'path' => $path,
                    'mime' => $file->getMimeType(),
                ]);

                $mediaSaved[] = [
                    'type' => $media->type,
                    'path' => '/storage/'.$media->path,
                    'mime' => $media->mime,
                ];

            }
        }

        DB::commit();

        // Retornar post con media
        return response()->json([
            'success' => true,
            'post' => [
                'id' => $post->id,
                'content' => $post->content,
                'media' => $mediaSaved,
                'created_at' => $post->created_at,
            ],
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }



    logger([
    'auth_check' => auth()->check(),
    'auth_id' => auth()->id(),
    'session' => session()->all(),
]);

}


public function index(Request $request)
{
    $page = $request->query('page', 1);
    $perPage = 5;
    $skip = ($page - 1) * $perPage;

    $posts = Post::orderBy('created_at', 'desc')
        ->skip($skip)
        ->take($perPage)
        ->get();

    $result = $posts->map(function ($post) {
        $user = $post->user_id ? \App\Models\User::find($post->user_id) : null;
        $media = PostMedia::where('post_id', (string)$post->id)->get();
        $reactionsCount = PostReaction::where('post_id', $post->id)
            ->select('reaction', DB::raw('count(*) as total'))
            ->groupBy('reaction')
            ->pluck('total', 'reaction');

        $userId = auth()->id();

        $userReaction = $userId
            ? PostReaction::where('post_id', $post->id)
                ->where('user_id', $userId)
                ->value('reaction')
            : null;




        return [
            'id' => (string) $post->id,
            'content' => $post->content,
            'created_at' => $post->created_at,
            'is_owner' => auth()->id() === $post->user_id,
            'reactions_count' => $reactionsCount,
            'comments_count' => Comment::where('post_id', $post->id)->count(),
            'user_reaction' => $userReaction,
            'user' => [
                'id' => $user?->id,
                'name' => $user->name ?? 'Usuario',
            ],
            'media' => $media->map(fn ($m) => [
                'type' => $m->type,
                'path' => '/storage/'.$m->path,
                'mime' => $m->mime,
            ])->toArray(),
        ];

    });

    return response()->json($result);
}


public function update(Request $request, $id)
{
    $post = Post::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $request->validate([
        'content' => 'nullable|string|max:2654',
        'media.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov|max:102400',
    ]);

    DB::beginTransaction();

    try {
        // Actualizar texto
        $post->update([
            'content' => $request->content
        ]);

        // 🔥 Si viene media nueva → borrar la anterior
        if ($request->hasFile('media') || $request->boolean('remove_media')) {


            $oldMedia = PostMedia::where('post_id', (string)$post->id)->get();

            foreach ($oldMedia as $m) {
                Storage::disk('public')->delete($m->path);
                $m->delete();
            }

            // Guardar nueva media
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $file) {
                    $path = $file->store('posts', 'public');

                    PostMedia::create([
                        'post_id' => (string)$post->id,
                        'type' => str_contains($file->getMimeType(), 'video') ? 'video' : 'image',
                        'path' => $path,
                        'mime' => $file->getMimeType(),
                    ]);
                }
            }
        }

        DB::commit();
        return response()->json(['success' => true]);

    } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


public function destroy($id)
{
    $post = Post::where('id', $id)
        ->where('user_id', auth()->id()) // 🔒 solo autor
        ->firstOrFail();

    $media = PostMedia::where('post_id', (string)$post->id)->get();

    foreach ($media as $m) {
        Storage::disk('public')->delete($m->path);

        $m->delete();
    }

    $post->delete();

    return response()->json(['success' => true]);
}

public function react(Request $request, $id)
{
    $request->validate([
        'reaction' => 'required|in:like,love,celebrate,funny,insightful,curious'
    ]);

    $reaction = PostReaction::where('post_id', $id)
        ->where('user_id', auth()->id())
        ->first();

    // 🔁 Si existe y es la misma → eliminar
    if ($reaction && $reaction->reaction === $request->reaction) {
        $reaction->delete();
    }
    // 🔄 Si existe y es diferente → actualizar
    elseif ($reaction) {
        $reaction->update([
            'reaction' => $request->reaction
        ]);
    }
    // ➕ Si no existe → crear
    else {
        PostReaction::create([
            'post_id' => $id,
            'user_id' => auth()->id(),
            'reaction' => $request->reaction
        ]);
    }

    // Conteo por tipo de reacción
    $counts = PostReaction::where('post_id', $id)
        ->select('reaction', DB::raw('count(*) as total'))
        ->groupBy('reaction')
        ->pluck('total', 'reaction');

    return response()->json([
        'counts' => $counts
    ]);
}


public function storeComment(Request $request, $id)
{
    $request->validate([
        'content' => 'required|string|max:1000'
    ]);

    $comment = Comment::create([
        'post_id' => $id,
        'user_id' => auth()->id(),
        'content' => $request->content
    ]);

    return response()->json([
        'id' => $comment->id,
        'content' => $comment->content,
        'user' => auth()->user()->name,
        'created_at' => $comment->created_at
    ]);
}

public function getComments($id)
{
    return Comment::where('post_id', $id)
        ->latest()
        ->get()
        ->map(fn($c) => [
            'user' => $c->user->name,
            'content' => $c->content,
            'created_at' => $c->created_at
        ]);
}



public function reactions($id)
{
    return PostReaction::where('post_id', $id)
        ->with('user:id,name')
        ->get()
        ->groupBy('reaction');
}


public function comments(Request $request, $id)
{
    return Comment::where('post_id', $id)
        ->latest()
        ->with('user:id,name')
        ->paginate(5)
        ->through(fn ($c) => [
            'id' => $c->id,
            'content' => $c->content,
            'user' => $c->user->name,
            'created_at' => $c->created_at->diffForHumans(),
            'is_owner' => auth()->id() === $c->user_id
        ]);
}

public function destroyComment($id)
{
    $comment = Comment::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $comment->delete();

    return response()->json(['success' => true]);
}




}
