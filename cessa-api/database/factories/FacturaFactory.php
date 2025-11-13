<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Factura;
use App\Models\Cliente; 

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Factura>
 */
class FacturaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'monto' => $this->faker->randomFloat(2, 100, 10000),
            'estado' => $this->faker->randomElement(['pendiente', 'pagada
', 'vencida']),
            'fecha_emision' => $this->faker->dateTimeBetween('-60 days', 'now')->format('Y-m-d H:i:s'),
            'fecha_vencimiento' => $this->faker->dateTimeBetween('now', '+30 days')->format('Y-m-d H:i:s'),
            'cliente_id' => Cliente::factory(),
        ];
    }
}
