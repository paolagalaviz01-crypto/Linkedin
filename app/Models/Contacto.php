<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contactos'; // Asegúrate que el nombre de la tabla sea correcto
    protected $fillable = [
        'user_id',
        'contacto_id',
        // agrega otros campos si existen
    ];
}
