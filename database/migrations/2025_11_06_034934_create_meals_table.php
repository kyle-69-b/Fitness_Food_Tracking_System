<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table) {
            $table->id();

            // foreign key references foods.id
            $table->foreignId('food_id')
                  ->constrained('foods')
                  ->onDelete('cascade');

            $table->string('meal_type'); // Breakfast, Lunch, Dinner, Snack
            $table->date('date')->default(now());
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};

