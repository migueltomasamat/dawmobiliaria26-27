<?php

namespace Database\Factories;

use App\Models\Inmueble;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inmueble>
 */
class InmuebleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'metros'=>fake()->numberBetween(90,500),
            'num_catastro'=>fake()->regexify("^[A-Z0-9]{14}[A-Z0-9]{4}[A-Z]{2}$"),
            'direccion'=>fake()->address(),
            'tipo'=>fake()->randomElement(['piso','garaje','chalet','adosado','parcela','campo','nave','local']),
            'precio'=>fake()->randomFloat(2,65000,3000000),
            'fecha_construccion'=>fake()->date(),
            'caracteristicas'=>'{"baños":2,"plantas":3}'
        ];
    }
}
