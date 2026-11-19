<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    public function definition(): array
    {
        $nacionalidades = [
            'Perú', 'Perú', 'Estados Unidos', 'Francia',
            'Alemania', 'Argentina', 'Chile', 'España', 'Brasil', 'Canadá',
        ];

        $nacionalidad = fake()->randomElement($nacionalidades);

        $documento = $nacionalidad === 'Perú'
            ? fake()->unique()->numerify('########')
            : strtoupper(fake()->unique()->bothify('??######'));

        return [
            'documento'        => $documento,
            'nombres'          => fake()->firstName(),
            'apellidos'        => fake()->lastName() . ' ' . fake()->lastName(),
            'fecha_nacimiento' => fake()->dateTimeBetween('-65 years', '-18 years')->format('Y-m-d'),
            'nacionalidad'     => $nacionalidad,
            'telefono'         => fake()->optional(0.85)->numerify('+51 9########'),
            'correo'           => fake()->optional(0.80)->safeEmail(),
        ];
    }
}