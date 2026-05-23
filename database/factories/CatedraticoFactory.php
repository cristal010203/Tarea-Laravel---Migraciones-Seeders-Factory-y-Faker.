<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CatedraticoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo'       => $this->faker->unique()->bothify('CAT-####'),
            'nombres'      => $this->faker->firstName(),
            'apellidos'    => $this->faker->lastName() . ' ' . $this->faker->lastName(),
            'email'        => $this->faker->unique()->safeEmail(),
            'telefono'     => $this->faker->numerify('####-####'),
            'especialidad' => $this->faker->randomElement([
                'Matemáticas',
                'Física',
                'Programación',
                'Base de Datos',
                'Redes y Telecomunicaciones',
                'Sistemas Operativos',
                'Inteligencia Artificial',
                'Administración de Empresas',
                'Contabilidad',
                'Estadística',
                'Seguridad Informática',
            ]),
            'titulo' => $this->faker->randomElement([
                'Licenciado',
                'Ingeniero',
                'Doctor',
                'Maestro',
                'Arquitecto',
            ]),
            'estado' => $this->faker->randomElement([
                'activo',
                'activo',
                'activo',
                'inactivo',
                'jubilado',
            ]),
        ];
    }
}