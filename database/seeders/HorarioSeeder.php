<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Horario;

class HorarioSeeder extends Seeder
{
    public function run(): void
    {
        $horarios = [
            // Dr. Juan Pérez - Lunes
            [
                'docente_id' => 1,
                'materia_id' => 3, // Base de Datos I
                'aula_id' => 3,    // LAB-201
                'grupo_id' => 3,   // G1-SEG-2024
                'dia_semana' => 'Lunes',
                'hora_inicio' => '08:00',
                'hora_fin' => '10:00',
                'periodo_academico' => '2024-1',
                'activo' => true,
            ],
            // MSc. María López - Martes
            [
                'docente_id' => 2,
                'materia_id' => 4, // Sistemas Operativos
                'aula_id' => 3,    // LAB-201
                'grupo_id' => 3,   // G1-SEG-2024
                'dia_semana' => 'Martes',
                'hora_inicio' => '10:30',
                'hora_fin' => '12:30',
                'periodo_academico' => '2024-1',
                'activo' => true,
            ],
            // Ing. Carlos Martínez - Miércoles
            [
                'docente_id' => 3,
                'materia_id' => 5, // Ingeniería de Software
                'aula_id' => 1,    // AULA-101
                'grupo_id' => 4,   // G1-TER-2024
                'dia_semana' => 'Miércoles',
                'hora_inicio' => '14:00',
                'hora_fin' => '16:00',
                'periodo_academico' => '2024-1',
                'activo' => true,
            ],
            // Dr. Juan Pérez - Jueves
            [
                'docente_id' => 1,
                'materia_id' => 3, // Base de Datos I
                'aula_id' => 3,    // LAB-201
                'grupo_id' => 3,   // G1-SEG-2024
                'dia_semana' => 'Jueves',
                'hora_inicio' => '16:30',
                'hora_fin' => '18:30',
                'periodo_academico' => '2024-1',
                'activo' => true,
            ],
        ];

        foreach ($horarios as $horario) {
            Horario::create($horario);
        }
    }
}