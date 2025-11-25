<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Modify the size column in cart_items table to support flexible sizes.
     */
    public function up(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // Change size from enum to varchar to support flexible sizes like "ONE SIZE"
            $table->string('size', 20)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            // Revert back to enum (this might cause data loss)
            $table->enum('size', ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'])->change();
        });
    }
};
