<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 👇 Fuerza a usar la tabla correcta
    protected $table = 'users';

    // Campos que se pueden asignar en masa
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'phone_number',
        'email_verified_at',
    ];

    // Campos que se ocultan al serializar
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Conversión de tipos
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
