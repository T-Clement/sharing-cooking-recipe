<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRecipeRequest;
use App\Http\Resources\RecipeResource;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $recipes = Recipe::query()
            ->latest()
            ->get();

        return RecipeResource::collection($recipes);
    }


    public function store(StoreRecipeRequest $request): JsonResponse
    {
        // transaction pour que si cela échoue, on ne se retrouve pas avec une demi-recette dans la BDD
        $recipe = DB::transaction(function () use ($request) {
            $data = $request->validated();

            $ingredients = $data['ingredients'] ?? [];
            $steps = $data['steps'] ?? [];

            unset(
                $data['ingredients'],
                $data['steps']
            );

            $recipe = Recipe::create($data);

            $recipe->ingredients()->createMany($ingredients);
            $recipe->steps()->createMany($steps);

            return $recipe;
        });

        return (new RecipeResource(
            $recipe->load(['ingredients', 'steps'])
        ))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Recipe $recipe): RecipeResource
    {
        return new RecipeResource(
            $recipe->load(['ingredients', 'steps'])
        );
    }


}
