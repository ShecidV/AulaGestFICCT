<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolSeeder::class,
            UserSeeder::class,
            DocenteSeeder::class,
            MateriaSeeder::class,
            AulaSeeder::class,
            GrupoSeeder::class,
            HorarioSeeder::class,
        ]);
    }
}