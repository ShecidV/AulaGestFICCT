<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario Administrador
        User::create([
            'name' => 'Administrador FICCT',
            'email' => 'admin@ficct.edu.bo',
            'password' => Hash::make('admin123'),
            'rol_id' => 1,
            'is_active' => true,
        ]);

        // Docente 1
        User::create([
            'name' => 'Dr. Juan Carlos Pérez',
            'email' => 'juan.perez@ficct.edu.bo',
            'password' => Hash::make('docente123'),
            'rol_id' => 2,
            'is_active' => true,
        ]);

        // Docente 2
        User::create([
            'name' => 'MSc. María Elena López',
            'email' => 'maria.lopez@ficct.edu.bo',
            'password' => Hash::make('docente123'),
            'rol_id' => 2,
            'is_active' => true,
        ]);

        // Docente 3
        User::create([
            'name' => 'Ing. Carlos Alberto Martínez',
            'email' => 'carlos.martinez@ficct.edu.bo',
            'password' => Hash::make('docente123'),
            'rol_id' => 2,
            'is_active' => true,
        ]);

        // Coordinador
        User::create([
            'name' => 'Lic. Ana Patricia García',
            'email' => 'ana.garcia@ficct.edu.bo',
            'password' => Hash::make('coordinador123'),
            'rol_id' => 3,
            'is_active' => true,
        ]);
    }
}