<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dni'=>fake()->regexify('^[0-9]{8}[A-Z]?$'),
            'nombre'=>fake()->name(),
            'direccion'=>fake()->address(),
            'telefono'=>fake()->phoneNumber(),
            'fecha_nac'=>fake()->date()
        ];
    }
}
