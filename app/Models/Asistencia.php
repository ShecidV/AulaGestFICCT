<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'horario_id',
        'docente_id',
        'fecha',
        'hora_llegada',
        'estado',
        'observaciones',
        'codigo_qr'
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora_llegada' => 'datetime:H:i',
    ];

    // Relación con Horario
    public function horario()
    {
        return $this->belongsTo(Horario::class);
    }

    // Relación con Docente
    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }

    // Scope por fecha
    public function scopePorFecha($query, $fecha)
    {
        return $query->where('fecha', $fecha);
    }

    // Scope por docente
    public function scopePorDocente($query, $docenteId)
    {
        return $query->where('docente_id', $docenteId);
    }

    // Scope por estado
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }
}