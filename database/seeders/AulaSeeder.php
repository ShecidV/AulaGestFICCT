<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aula;

class AulaSeeder extends Seeder
{
    public function run(): void
    {
        $aulas = [
            [
                'codigo_aula' => 'AULA-101',
                'nombre' => 'Aula Principal 101',
                'capacidad' => 40,
                'tipo' => 'aula',
                'disponible' => true,
                'equipamiento' => 'Proyector, Pizarra acrílica',
            ],
            [
                'codigo_aula' => 'AULA-102',
                'nombre' => 'Aula 102',
                'capacidad' => 35,
                'tipo' => 'aula',
                'disponible' => true,
                'equipamiento' => 'Pizarra acrílica',
            ],
            [
                'codigo_aula' => 'LAB-201',
                'nombre' => 'Laboratorio de Computación 1',
                'capacidad' => 25,
                'tipo' => 'laboratorio',
                'disponible' => true,
                'equipamiento' => '25 computadoras, Proyector, Red',
            ],
            [
                'codigo_aula' => 'LAB-202',
                'nombre' => 'Laboratorio de Computación 2',
                'capacidad' => 30,
                'tipo' => 'laboratorio',
                'disponible' => true,
                'equipamiento' => '30 computadoras, Servidores',
            ],
            [
                'codigo_aula' => 'AULA-301',
                'nombre' => 'Aula de Postgrado',
                'capacidad' => 20,
                'tipo' => 'aula',
                'disponible' => true,
                'equipamiento' => 'Proyector, Aire acondicionado',
            ],
        ];

        foreach ($aulas as $aula) {
            Aula::create($aula);
        }
    }
}