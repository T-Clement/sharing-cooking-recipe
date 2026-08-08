<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'servings' => $this->servings,
            'prep_time_minutes' => $this->prep_time_minutes,
            'cook_time_minutes' => $this->cook_time_minutes,
            'source_url' => $this->source_url,


            // avec whenLoaded(), ne se charge que sur la vue de la recette
            // pour les ingrédients et les étapes de la recette 
            'ingredients' => RecipeIngredientResource::collection(
                $this->whenLoaded('ingredients')
            ),

            'steps' => RecipeStepResource::collection(
                $this->whenLoaded('steps')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
