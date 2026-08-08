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

        # Exemples possibles : 
            // original_text = "2 c. à soupe de sauce soja"
            // quantity      = 2
            // unit          = "c. à soupe"
            // name          = "sauce soja"

            // OU

            // original_text = "sel, selon votre goût"
            // quantity      = null
            // unit          = null
            // name          = "sel"

        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();

            $table
                ->foreignId('recipe_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedInteger('position');

            $table->decimal('quantity', 10, 3)->nullable();
            $table->string('unit')->nullable();
            $table->string("name");

            $table->text('original_text')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};
