<?php

namespace Database\Factories;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'servings' => fake()->numberBetween(1, 8),
            'prep_time_minutes' => fake()->numberBetween(5, 60),
            'cook_time_minutes' => fake()->numberBetween(5, 120),
            'source_url' => fake()->optional()->url(),
        ];
    }
}
