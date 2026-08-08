<?php

use App\Http\Controllers\Api\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/api/health', function () {
    return response()->json([
        'status' => 'ok'
    ]);
});

Route::apiResource('/api/recipes', RecipeController::class)
    ->only([
        'index',
        'store',
        'show',
    ]);