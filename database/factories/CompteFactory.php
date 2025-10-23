<?php

namespace Database\Factories;

use App\Enums\StatutCompte;
use App\Enums\TypeCompte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Compte>
 */
class CompteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'numero_compte' => fake()->unique()->numerify('CPT-########'),
            'solde' => fake()->randomFloat(2, 0, 1000000),
            'type_compte' => fake()->randomElement(TypeCompte::cases())->value,
            'status_compte' => fake()->randomElement(StatutCompte::cases())->value,
            'telephone' => '+221' . fake()->randomElement(['7', '8', '6']) . fake()->numerify('#######'),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
