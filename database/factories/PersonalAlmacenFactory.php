<?php

namespace Database\Factories;

use App\Models\PersonalAlmacen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PersonalAlmacen>
 */
class PersonalAlmacenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'         => null,
            'dni'             => fake()->unique()->numerify('########'),
            'nombres'         => fake()->firstName(),
            'apellidos'       => fake()->lastName() . ' ' . fake()->lastName(),
            'turno'           => fake()->randomElement(['Mañana (06:00 - 14:00)', 'Tarde (14:00 - 22:00)', 'Completo (08:00 - 17:00)']),
            'codigo_empleado' => 'EMP-' . fake()->unique()->numerify('###'),
            'activo'          => true,
        ];
    }
}