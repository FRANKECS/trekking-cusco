<?php

namespace Database\Factories;

use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\PersonalAlmacen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alquiler>
 */
class AlquilerFactory extends Factory
{
    public function definition(): array
    {
        $equipos = [
            'Carpa 4 estaciones Doite + 2 bolsas de dormir -10°C + 2 colchonetas térmicas (Ruta Salkantay)',
            'Mochila 65L Deuter + bastones de trekking fibra de carbono + linterna frontal (Camino Inca)',
            'Bolsa de dormir pluma -15°C + crampones + polainas impermeables (Nevado Ausangate)',
            'Kit completo pareja: Carpa térmica 3P + cocinilla a gas + set de ollas + 2 aislantes (Choquequirao)',
            'Bastones de aluminio par + poncho impermeable + mochila ataque 30L (Laguna Humantay / Vinicunca)',
            'Carpa alta montaña 2P + 2 bolsas de dormir -12°C + lámpara recargable (Lares Trek)',
        ];

        $salida  = fake()->dateTimeBetween('-15 days', '+10 days');
        $dias    = fake()->numberBetween(2, 6);
        $retorno = (clone $salida)->modify("+{$dias} days");

        return [
            'cliente_id'          => Cliente::factory(),
            'personal_almacen_id' => PersonalAlmacen::factory(),
            'fecha_salida'        => $salida,
            'fecha_retorno'       => $retorno,
            'equipo_detalle'      => fake()->randomElement($equipos),
            'estado'              => fake()->randomElement(['reservado', 'entregado', 'devuelto', 'cancelado']),
        ];
    }
}