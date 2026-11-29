<?php

namespace Database\Factories;

use App\Models\Budget;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(2, true),
            'amount' => fake()->numberBetween(100, 50000),
            'type' => fake()->randomElement(['general', 'goal']),
            'user_id' => User::factory(),
        ];
    }
}
