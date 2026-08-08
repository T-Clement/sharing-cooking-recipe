<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeIngredient extends Model
{
    protected $fillable = [
        'position',
        'quantity',
        'unit',
        'name',
        'original_text',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }

    // pour l'instant chaque ingrédient est unique à la recette
    // -> à revoir quand gestion de la liste de course, pour créer une liste 
        // d'ingrédients / une table entité Ingredients à part
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
