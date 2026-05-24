<?php

namespace Database\Seeders;

use App\Models\Alumno;
use Illuminate\Database\Seeder;

class AlumnosTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creando 8,000 alumnos...');
        Alumno::factory()->count(2000)->create();
        Alumno::factory()->count(2000)->create();
        Alumno::factory()->count(2000)->create();
        Alumno::factory()->count(2000)->create();
        $this->command->info('✓ 8,000 alumnos creados correctamente.');
    }
}