<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
//Importar modelos
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Post;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    //la tabla correcta
    protected $table = 'users';

    // Campos que se pueden asignar en masa
    protected $fillable = [
    'name',
    'lastname',
    'email',
    'password',
    'role',
    'status',
    'phone_number',
    'email_verified_at',
    'institution',
    'career',
    'last_position',
    'work_institution',
    'phone_verified_at',
    'userid',
    'title',
    'frequency',
    'description',
    'image_path'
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

     //Accesor para obtener la inicial del nombre del usuario en mayúscula.  
    protected function profileInitial(): Attribute
    {
        return Attribute::make(
            // La función 'get' define la lógica de cálculo
            get: fn () => strtoupper(substr($this->name, 0, 1)),
        );
    }

//Relaciones de eloquent
// Relación 1:1: Un usuario tiene UN perfil
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // Relación 1:N: Un usuario tiene MUCHAS experiencias
    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    // Relación 1:N: Un usuario tiene MUCHOS posts
    public function posts()
    {
        // Usamos 'latest()' para ordenar por fecha de creación descendente
        return $this->hasMany(Post::class)->latest(); 
    }

    public function newsletters() {
        return $this->hasMany(Newsletter::class);
    }

}
