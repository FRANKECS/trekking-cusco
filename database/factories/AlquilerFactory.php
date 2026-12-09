<?php

namespace Database\Factories;

use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\PersonalAlmacen;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class AlquilerFactory extends Factory
{
    public function definition(): array
    {
        $dia = Carbon::today()->addDays(fake()->numberBetween(-3, 3));
        while ($dia->isWeekend()) {
            $dia->addDay();
        }

        $turno = fake()->randomElement(Alquiler::turnos());
        $inicio = $dia->copy()->setTimeFromTimeString($turno);

        return [
            'cliente_id'          => Cliente::factory(),
            'personal_almacen_id' => PersonalAlmacen::factory(),
            'fecha_salida'        => $inicio,
            'fecha_retorno'       => $inicio->copy()->addMinutes(Alquiler::DURACION_MINUTOS),
            'equipo_detalle'      => fake()->randomElement([
                'Carpa 4 estaciones + 2 bolsas de dormir -10°C',
                'Mochila 65L + bastones de trekking + colchoneta',
                'Kit completo Salkantay (carpa, aislante, linterna frontal)',
                'Botas impermeables talla 42 + casaca térmica',
                'Cocinilla portátil + juego de ollas + termo 1L',
            ]),
            'estado' => $inicio->isPast()
                ? fake()->randomElement(['devuelto', 'cancelado'])
                : fake()->randomElement(['pendiente', 'confirmado']),
        ];
    }
}