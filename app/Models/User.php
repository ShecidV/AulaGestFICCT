<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol_id',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relación con Rol
    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }

    // Relación con Docente
    public function docente()
    {
        return $this->hasOne(Docente::class);
    }

    // Métodos de verificación de roles
    public function isAdmin()
    {
        return $this->rol->nombre === 'admin';
    }

    public function isDocente()
    {
        return $this->rol->nombre === 'docente';
    }

    public function isCoordinador()
    {
        return $this->rol->nombre === 'coordinador';
    }

    public function isAutoridad()
    {
        return $this->rol->nombre === 'autoridad';
    }
}