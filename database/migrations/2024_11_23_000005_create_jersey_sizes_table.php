<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the jersey_sizes table for size-specific inventory management.
     */
    public function up(): void
    {
        Schema::create('jersey_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jersey_id')->constrained()->onDelete('cascade');
            $table->enum('size', ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL']);
            $table->integer('stock_quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jersey_sizes');
    }
};
