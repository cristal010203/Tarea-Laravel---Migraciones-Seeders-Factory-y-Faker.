<?php

namespace Database\Factories;

use App\Models\Catedratico;
use Illuminate\Database\Eloquent\Factories\Factory;

class CursoFactory extends Factory
{
    public function definition(): array
    {
        $prefijos = [
            'Introducción a',
            'Fundamentos de',
            'Tópicos de',
            'Avanzado en',
            'Taller de',
            'Seminario de',
            'Laboratorio de',
        ];

        $temas = [
            'Programación Orientada a Objetos',
            'Bases de Datos Relacionales',
            'Algoritmos y Estructuras de Datos',
            'Redes de Computadoras',
            'Sistemas Operativos',
            'Ingeniería de Software',
            'Inteligencia Artificial',
            'Desarrollo Web',
            'Seguridad Informática',
            'Cálculo Diferencial',
            'Álgebra Lineal',
            'Estadística Aplicada',
            'Administración de Proyectos',
            'Contabilidad General',
            'Física General',
            'Marketing Digital',
        ];

        $prefijo = $this->faker->randomElement($prefijos);
        $tema    = $this->faker->randomElement($temas);

        return [
            'codigo'         => $this->faker->unique()->bothify('CUR-####-??'),
            'nombre'         => "{$prefijo} {$tema}",
            'descripcion'    => $this->faker->sentence(12),
            'creditos'       => $this->faker->randomElement([3, 4, 5, 6]),
            'cupo_maximo'    => $this->faker->numberBetween(20, 50),
            'modalidad'      => $this->faker->randomElement([
                'presencial',
                'presencial',
                'virtual',
                'hibrido',
            ]),
            'estado'         => $this->faker->randomElement([
                'activo',
                'activo',
                'activo',
                'inactivo',
                'cancelado',
            ]),
            'catedratico_id' => Catedratico::inRandomOrder()->value('id'),
        ];
    }
}