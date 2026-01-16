<?php

namespace App\Models\Mongo;

use MongoDB\Laravel\Eloquent\Model;

class MediaFile extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'media_files';

    protected $fillable = [
        'user_id',
        'type',        // avatar | cover | post_image | post_video
        'context',     // profile | post
        'related_id',  // post_id si aplica
        'path',
        'mime',
        'size',
    ];
}
