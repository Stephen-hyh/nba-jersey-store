<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the teams table for storing NBA team information.
     */
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., "L.A. Lakers"
            $table->string('slug')->unique(); // e.g., "la-lakers"
            $table->string('logo')->nullable(); // Path to team logo image
            $table->enum('conference', ['Eastern', 'Western']); // NBA conference
            $table->string('division'); // e.g., "Pacific", "Atlantic"
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
