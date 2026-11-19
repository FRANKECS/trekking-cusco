<?php

namespace Database\Factories;

use App\Models\Alquiler;
use App\Models\Devolucion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Devolucion>
 */
class DevolucionFactory extends Factory
{
    public function definition(): array
    {
        $conDano = fake()->boolean(30);

        $observaciones = [
            'Cierre de carpa atascado con barro de Salkantay; requiere limpieza y lubricación.',
            'Varilla de aluminio ligeramente doblada por viento fuerte en campamento.',
            'Falta una punta de goma en bastón de trekking y funda de bolsa de dormir húmeda.',
            'Pequeña rasgadura en el sobretecho de la carpa (aprox. 3 cm).',
        ];

        return [
            'alquiler_id'         => Alquiler::factory()->state(['estado' => 'devuelto']),
            'estado_equipo'       => $conDano
                ? fake()->randomElement(['Con daños leves', 'Sucio / húmedo', 'Incompleto'])
                : fake()->randomElement(['Óptimo', 'Bueno (uso normal)']),
            'observaciones_danos' => $conDano ? fake()->randomElement($observaciones) : null,
            'penalidad'           => $conDano ? fake()->randomFloat(2, 15, 120) : 0.00,
        ];
    }
}