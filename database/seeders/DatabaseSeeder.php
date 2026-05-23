<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AlumnosTableSeeder::class,
            CatedraticosTableSeeder::class,  // primero catedráticos
            CursosTableSeeder::class,         // luego cursos (necesita catedráticos)
        ]);
    }
}