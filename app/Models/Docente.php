<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'codigo_docente',
        'telefono',
        'especialidad',
        'carga_horaria_maxima',
        'activo'
    ];

    // Relación con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Horarios
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    // Relación con Asistencias
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    // Accessor para carga horaria utilizada
    public function getCargaHorariaUtilizadaAttribute()
    {
        return $this->horarios()->where('activo', true)->count() * 2; // 2 horas por clase
    }

    // Accessor para carga horaria disponible
    public function getCargaHorariaDisponibleAttribute()
    {
        return $this->carga_horaria_maxima - $this->carga_horaria_utilizada;
    }
}
