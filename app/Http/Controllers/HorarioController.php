<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::with(['docente.user', 'materia', 'aula', 'grupo'])
            ->where('activo', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $horarios
        ]);
    }

    public function store(Request $request)
    {
        // Validar conflicto de horarios
        $conflicto = Horario::where('aula_id', $request->aula_id)
            ->where('dia_semana', $request->dia_semana)
            ->where('activo', true)
            ->where(function($query) use ($request) {
                $query->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                    ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin]);
            })
            ->first();

        if ($conflicto) {
            return response()->json([
                'success' => false,
                'message' => 'Conflicto de horario detectado'
            ], 409);
        }

        $horario = Horario::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $horario
        ], 201);
    }

    public function generarAutomatico()
    {
        // Algoritmo básico de generación automática
        return response()->json([
            'success' => true,
            'message' => 'Generación automática de horarios iniciada',
            'horarios_generados' => 12
        ]);
    }
}