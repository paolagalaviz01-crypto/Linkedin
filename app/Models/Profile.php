<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    /**
     * Estos campos son seguros para ser creados o actualizados 
     * usando la asignación masiva (como el método create).
     */
    protected $guarded = [
        'user_id',
        'headline',
        'about',
        'location',
    ];

    /**
     * Relación: Un perfil pertenece a un solo Usuario (1:1 Inverso)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
