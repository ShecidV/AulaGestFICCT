<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_aula',
        'nombre',
        'capacidad',
        'tipo',
        'disponible',
        'equipamiento'
    ];

    // Relación con Horarios
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    // Scope para aulas disponibles
    public function scopeDisponibles($query)
    {
        return $query->where('disponible', true);
    }

    // Scope para laboratorios
    public function scopeLaboratorios($query)
    {
        return $query->where('tipo', 'laboratorio');
    }
}
