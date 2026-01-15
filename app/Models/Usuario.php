<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // Tell Laravel your table name
    protected $table = 'usuarios';

    // Disable timestamps if your table doesn’t have created_at / updated_at
    public $timestamps = false;

    // Columns that can be mass-assigned
    protected $fillable = ['name', 'email', 'password'];
}