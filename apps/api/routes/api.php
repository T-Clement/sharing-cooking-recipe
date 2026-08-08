<?php

use App\Http\Controllers\Api\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok'
    ]);
});

Route::apiResource('/recipes', RecipeController::class)
    ->only([
        'index',
        'store',
        'show',
    ]);