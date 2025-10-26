<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Materia;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        $materias = [
            [
                'codigo_materia' => 'INF-110',
                'nombre' => 'Introducción a la Informática',
                'semestre' => 1,
                'horas_semanales' => 6,
                'descripcion' => 'Fundamentos de la informática y computación',
                'activa' => true,
            ],
            [
                'codigo_materia' => 'INF-120',
                'nombre' => 'Programación I',
                'semestre' => 1,
                'horas_semanales' => 8,
                'descripcion' => 'Fundamentos de programación con Python',
                'activa' => true,
            ],
            [
                'codigo_materia' => 'INF-210',
                'nombre' => 'Base de Datos I',
                'semestre' => 2,
                'horas_semanales' => 8,
                'descripcion' => 'Diseño y gestión de bases de datos',
                'activa' => true,
            ],
            [
                'codigo_materia' => 'INF-220',
                'nombre' => 'Sistemas Operativos',
                'semestre' => 2,
                'horas_semanales' => 6,
                'descripcion' => 'Administración de sistemas operativos',
                'activa' => true,
            ],
            [
                'codigo_materia' => 'INF-310',
                'nombre' => 'Ingeniería de Software',
                'semestre' => 3,
                'horas_semanales' => 8,
                'descripcion' => 'Metodologías de desarrollo de software',
                'activa' => true,
            ],
        ];

        foreach ($materias as $materia) {
            Materia::create($materia);
        }
    }
}