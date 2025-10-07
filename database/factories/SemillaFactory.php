<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Semilla>
 */
class SemillaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $familias = ['Fabaceae', 'Poaceae', 'Solanaceae', 'Asteraceae', 'Brassicaceae'];

        return [
            'nombre_comun'      => fake()->word(), // ej: "frijol"
            'nombre_cientifico' => ucfirst(fake()->word()) . ' ' . fake()->word(), // ej: "Phaseolus vulgaris"
            'familia'           => fake()->randomElement($familias),
        ];
    }
}
