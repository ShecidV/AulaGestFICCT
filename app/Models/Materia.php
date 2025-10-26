<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_materia',
        'nombre',
        'semestre',
        'horas_semanales',
        'descripcion',
        'activa'
    ];

    // Relación con Horarios
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }
}
