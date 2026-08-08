<?php

namespace Tests\Feature;

use App\Models\Recipe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipe_can_have_ingredients(): void
    {
        $recipe = Recipe::factory()->create();

        $recipe->ingredients()->create([
            'position' => 1,
            'quantity' => 2,
            'unit' => 'c. à soupe',
            'name' => 'sauce soja',
            'original_text' => '2 c. à soupe de sauce soja',
        ]);

        $this->assertCount(1, $recipe->ingredients);
        $this->assertSame('sauce soja', $recipe->ingredients->first()->name);
    }

    public function test_recipe_can_have_steps(): void
    {
        $recipe = Recipe::factory()->create();

        $recipe->steps()->create([
            'position' => 1,
            'text' => 'Émincer les oignons.',
        ]);

        $this->assertCount(1, $recipe->steps);
        $this->assertSame(
            'Émincer les oignons.',
            $recipe->steps->first()->text
        );
    }

    public function test_ingredients_are_ordered_by_position(): void
    {
        $recipe = Recipe::factory()->create();

        $recipe->ingredients()->create([
            'position' => 2,
            'name' => 'Oignons',
        ]);

        $recipe->ingredients()->create([
            'position' => 1,
            'name' => 'Huile',
        ]);

        $this->assertSame(
            ['Huile', 'Oignons'],
            $recipe->ingredients->pluck('name')->all()
        );
    }

    public function test_steps_are_ordered_by_position(): void
    {
        $recipe = Recipe::factory()->create();

        $recipe->steps()->create([
            'position' => 2,
            'text' => 'Faire cuire.',
        ]);

        $recipe->steps()->create([
            'position' => 1,
            'text' => 'Préparer les ingrédients.',
        ]);

        $this->assertSame(
            ['Préparer les ingrédients.', 'Faire cuire.'],
            $recipe->steps->pluck('text')->all()
        );
    }

    public function test_deleting_recipe_deletes_ingredients_and_steps(): void
    {
        $recipe = Recipe::factory()->create();

        $ingredient = $recipe->ingredients()->create([
            'position' => 1,
            'name' => 'Riz',
        ]);

        $step = $recipe->steps()->create([
            'position' => 1,
            'text' => 'Faire cuire le riz.',
        ]);

        $recipe->delete();

        $this->assertDatabaseMissing('recipe_ingredients', [
            'id' => $ingredient->id,
        ]);

        $this->assertDatabaseMissing('recipe_steps', [
            'id' => $step->id,
        ]);
    }
}