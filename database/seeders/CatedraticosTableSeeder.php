<?php

namespace Database\Seeders;

use App\Models\Catedratico;
use Illuminate\Database\Seeder;

class CatedraticosTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creando 250 catedráticos...');
        Catedratico::factory()->count(250)->create();
        $this->command->info('✓ 250 catedráticos creados correctamente.');
    }
}