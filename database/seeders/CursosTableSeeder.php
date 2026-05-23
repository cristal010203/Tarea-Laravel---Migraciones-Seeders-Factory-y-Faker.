<?php

namespace Database\Seeders;

use App\Models\Curso;
use Illuminate\Database\Seeder;

class CursosTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creando 1500 cursos...');
        Curso::factory()->count(500)->create();
        Curso::factory()->count(500)->create();
        Curso::factory()->count(500)->create();
        $this->command->info('✓ 1500 cursos creados correctamente.');
    }
}