<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model
{
    use HasFactory;

    // AÑADE ESTA LÍNEA para deshabilitar temporalmente la protección de Mass Assignment
    protected $guarded = []; 

    /**
     * Relación: Una experiencia pertenece a un solo Usuario (1:N Inverso)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

