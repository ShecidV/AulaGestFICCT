<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grupo;

class GrupoSeeder extends Seeder
{
    public function run(): void
    {
        $grupos = [
            [
                'codigo_grupo' => 'G1-2024',
                'nombre' => 'Grupo 1 - Primero',
                'numero_estudiantes' => 35,
                'turno' => 'mañana',
                'activo' => true,
            ],
            [
                'codigo_grupo' => 'G2-2024',
                'nombre' => 'Grupo 2 - Primero',
                'numero_estudiantes' => 32,
                'turno' => 'tarde',
                'activo' => true,
            ],
            [
                'codigo_grupo' => 'G1-SEG-2024',
                'nombre' => 'Grupo 1 - Segundo',
                'numero_estudiantes' => 28,
                'turno' => 'mañana',
                'activo' => true,
            ],
            [
                'codigo_grupo' => 'G1-TER-2024',
                'nombre' => 'Grupo 1 - Tercero',
                'numero_estudiantes' => 25,
                'turno' => 'noche',
                'activo' => true,
            ],
        ];

        foreach ($grupos as $grupo) {
            Grupo::create($grupo);
        }
    }
}