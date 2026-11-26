<?php

namespace Database\Factories;

use App\Models\PersonalAlmacen;
use Illuminate\Database\Eloquent\Factories\Factory;

class PersonalAlmacenFactory extends Factory
{
    protected $model = PersonalAlmacen::class;

    public function definition(): array
    {
        return [
            'user_id'         => null,
            'dni'             => fake()->unique()->numerify('########'),
            'codigo_empleado' => 'ALM-' . fake()->unique()->numerify('###'),
            'nombres'         => fake()->firstName(),
            'apellidos'       => fake()->lastName() . ' ' . fake()->lastName(),
            'turno'           => fake()->randomElement(PersonalAlmacen::TURNOS),
            'activo'          => true,
        ];
    }
}