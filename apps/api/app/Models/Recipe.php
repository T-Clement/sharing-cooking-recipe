<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    /** @use HasFactory<\Database\Factories\RecipeFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'servings',
        'prep_time_minutes',
        'cook_time_minutes',
        'source_url'
    ];


    public function ingredients(): HasMany 
    {
        return $this->hasMany(RecipeIngredient::class)->orderBy("position");
    }


    public function steps(): HasMany
    {
        return $this->hasMany(RecipeStep::class)->orderBy("position");
    }
}
