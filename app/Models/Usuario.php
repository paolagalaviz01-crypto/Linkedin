<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios'; // nombre exacto de tu tabla

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'contraseña',
        'es_admin',
    ];

    protected $hidden = [
        'contraseña',
    ];

    // 🔑 Decirle a Laravel que "contraseña" es la clave usada para autenticación
    public function getAuthPassword()
    {
        return $this->contraseña;
    }
}

