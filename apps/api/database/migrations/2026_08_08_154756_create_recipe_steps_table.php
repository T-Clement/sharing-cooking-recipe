<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // importance de l'ordre / position car les étapes se font dans un ordre précis
        Schema::create('recipe_steps', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('recipe_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedInteger('position');
            $table->text('text');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipe_steps');
    }
};
