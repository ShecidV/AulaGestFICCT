<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_grupo',
        'nombre',
        'numero_estudiantes',
        'turno',
        'activo'
    ];

    // Relación con Horarios
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    // Scope para grupos activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Scope por turno
    public function scopePorTurno($query, $turno)
    {
        return $query->where('turno', $turno);
    }
}