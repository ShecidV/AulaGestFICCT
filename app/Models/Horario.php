<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $fillable = [
        'docente_id',
        'materia_id',
        'aula_id',
        'grupo_id',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'periodo_academico',
        'activo'
    ];

    protected $casts = [
        'hora_inicio' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i',
    ];

    // Relación con Docente
    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }

    // Relación con Materia
    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    // Relación con Aula
    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }

    // Relación con Grupo
    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    // Relación con Asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    // Scope para horarios activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Scope por día de la semana
    public function scopePorDia($query, $dia)
    {
        return $query->where('dia_semana', $dia);
    }

    // Accessor para duración en horas
    public function getDuracionHorasAttribute()
    {
        $inicio = strtotime($this->hora_inicio);
        $fin = strtotime($this->hora_fin);
        return ($fin - $inicio) / 3600; // Convertir a horas
    }
}
