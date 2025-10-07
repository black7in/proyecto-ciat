<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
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
            'nombre'    => fake()->firstName(),
            'apellido'  => fake()->lastName(),
            'direccion' => fake()->optional()->address(),
            'cel'       => fake()->optional()->phoneNumber(),
            'email'     => fake()->boolean(70) ? fake()->unique()->safeEmail() : null,
            'tipo' => fake()->randomElement(['productor', 'empresa']),
        ];
    }
}
