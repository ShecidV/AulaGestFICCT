<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'admin', 'descripcion' => 'Administrador del sistema'],
            ['nombre' => 'docente', 'descripcion' => 'Docente de la facultad'],
            ['nombre' => 'coordinador', 'descripcion' => 'Coordinador académico'],
            ['nombre' => 'autoridad', 'descripcion' => 'Autoridad facultativa'],
        ];

        foreach ($roles as $role) {
            Rol::create($role);
        }
    }
}