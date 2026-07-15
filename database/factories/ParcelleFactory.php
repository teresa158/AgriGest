<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Parcelle>
 */
class ParcelleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cultures = ['Blé', 'Maïs', 'Tournesol', 'Orge', 'Colza', 'Soja', 'Betterave', 'Pomme de terre'];

        return [
            'nom'        => 'Parcelle ' . $this->faker->unique()->bothify('??-###'),
            'superficie' => $this->faker->randomFloat(2, 0.5, 50),
            'culture'    => $this->faker->randomElement($cultures),
            'date_plantation' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'statut' => $this->faker->randomElement(['Active', 'En repos', 'Récoltée']),
        ];
    }
}
