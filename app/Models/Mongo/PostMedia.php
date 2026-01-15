<?php

namespace App\Models\Mongo;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\Mongo\PostMedia;

class PostMedia extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'post_media';

    protected $fillable = [
        'post_id',
        'type',
        'path',
        'mime'
    ];


    public function index()
{
    $posts = Post::with('user')->latest()->get();

    $posts->map(function($post) {
        $post->media = PostMedia::where('post_id', (string)$post->id)->get();
        return $post;
    });

    return response()->json($posts);
}

}
