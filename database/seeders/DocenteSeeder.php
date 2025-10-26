<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Docente;

class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = [
            [
                'user_id' => 2, // Juan Pérez
                'codigo_docente' => 'DOC-001',
                'telefono' => '77123456',
                'especialidad' => 'Base de Datos, Inteligencia Artificial',
                'carga_horaria_maxima' => 40,
                'activo' => true,
            ],
            [
                'user_id' => 3, // María López
                'codigo_docente' => 'DOC-002',
                'telefono' => '77894561',
                'especialidad' => 'Sistemas Operativos, Redes',
                'carga_horaria_maxima' => 36,
                'activo' => true,
            ],
            [
                'user_id' => 4, // Carlos Martínez
                'codigo_docente' => 'DOC-003',
                'telefono' => '77234567',
                'especialidad' => 'Ingeniería de Software, Desarrollo Web',
                'carga_horaria_maxima' => 38,
                'activo' => true,
            ],
        ];

        foreach ($docentes as $docente) {
            Docente::create($docente);
        }
    }
}