<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeIngredientResource extends JsonResource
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
            'position' => $this->position,
            'quantity' => $this->quantity !== null
                ? (float) $this->quantity
                : null,
            'unit' => $this->unit,
            'name' => $this->name,
            'original_text' => $this->original_text,
        ];
    }
}
