<?php

namespace App\Models\Mongo;

use MongoDB\Laravel\Eloquent\Model;

class PostMedia extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'post_media';

    protected $fillable = [
        'post_id',
        'type',
        'path',
        'mime',
    ];
}
