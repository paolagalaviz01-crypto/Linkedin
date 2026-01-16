<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

// Modelos relacionados
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Newsletter;
use App\Models\Skill;
use App\Models\Invitation;
use App\Models\Education;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Tabla asociada
     */
    protected $table = 'users';

    /**
     * Campos asignables en masa
     */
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
    ];

    /**
     * Campos ocultos al serializar
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts (Laravel moderno)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Accesor: inicial del nombre en mayúscula
     */
    protected function profileInitial(): Attribute
    {
        return Attribute::make(
            get: fn () => strtoupper(substr($this->name, 0, 1))
        );
    }

    /* ==========================
       Relaciones Eloquent
    ========================== */

    // 1:1 → Perfil
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // 1:N → Experiencias
    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    // 1:N → Posts (ordenados por fecha)
    public function posts()
    {
        return $this->hasMany(Post::class)->latest();
    }

    // 1:N → Newsletters
    public function newsletters()
    {
        return $this->hasMany(Newsletter::class);
    }

        public function sentInvitations()
    {
        return $this->hasMany(Invitation::class, 'sender_id');
    }

    public function receivedInvitations()
    {
        return $this->hasMany(Invitation::class, 'receiver_id');
    }

        public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function educations()
    {
        return $this->hasMany(Education::class);
    }

}
