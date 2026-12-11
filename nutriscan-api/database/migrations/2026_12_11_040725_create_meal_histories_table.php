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
        Schema::create('meal_histories', function (Blueprint $table) {
            $table->id('meal_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('meal_description');
            $table->integer('calories');
            $table->decimal('sugar', 6, 1);
            $table->integer('sodium');
            $table->string('feedback');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_histories');
    }
};
