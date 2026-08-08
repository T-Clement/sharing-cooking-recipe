<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipe_can_be_created(): void
    {
        $response = $this->postJson('/api/recipes', [
            'title' => 'Poulet teriyaki',
            'description' => 'Poulet avec une sauce teriyaki maison.',
            'servings' => 4,
            'prep_time_minutes' => 15,
            'cook_time_minutes' => 20,
            'source_url' => 'https://example.com/poulet-teriyaki',

            'ingredients' => [
                [
                    'position' => 1,
                    'quantity' => 500,
                    'unit' => 'g',
                    'name' => 'poulet',
                    'original_text' => '500 g de poulet',
                ],
                [
                    'position' => 2,
                    'quantity' => 2,
                    'unit' => 'c. à soupe',
                    'name' => 'sauce soja',
                    'original_text' => '2 c. à soupe de sauce soja',
                ],
            ],

            'steps' => [
                [
                    'position' => 1,
                    'text' => 'Découper le poulet.',
                ],
                [
                    'position' => 2,
                    'text' => 'Faire cuire le poulet.',
                ],
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.title', 'Poulet teriyaki')
            ->assertJsonCount(2, 'data.ingredients')
            ->assertJsonCount(2, 'data.steps');

        $this->assertDatabaseHas('recipes', [
            'title' => 'Poulet teriyaki',
        ]);

        $this->assertDatabaseHas('recipe_ingredients', [
            'name' => 'sauce soja',
        ]);

        $this->assertDatabaseHas('recipe_steps', [
            'text' => 'Découper le poulet.',
        ]);
    }

    public function test_recipes_can_be_listed(): void
    {
        Recipe::factory()->count(3)->create();

        $response = $this->getJson('/api/recipes');

        $response
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_recipe_can_be_shown(): void
    {
        $recipe = Recipe::factory()->create([
            'title' => 'Curry japonais',
        ]);

        $recipe->ingredients()->create([
            'position' => 1,
            'quantity' => 2,
            'unit' => null,
            'name' => 'carottes',
        ]);

        $recipe->steps()->create([
            'position' => 1,
            'text' => 'Couper les légumes.',
        ]);

        $response = $this->getJson("/api/recipes/{$recipe->id}");

        $response
            ->assertOk()
            ->assertJsonPath('data.title', 'Curry japonais')
            ->assertJsonPath(
                'data.ingredients.0.name',
                'carottes'
            )
            ->assertJsonPath(
                'data.steps.0.text',
                'Couper les légumes.'
            );
    }

    public function test_recipe_title_is_required(): void
    {
        $response = $this->postJson('/api/recipes', [
            'servings' => 4,
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
            ]);
    }
}