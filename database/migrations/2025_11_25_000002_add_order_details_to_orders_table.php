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
        Schema::table('orders', function (Blueprint $table) {
            // Add missing order detail fields
            $table->decimal('subtotal', 10, 2)->after('total_amount')->default(0);
            $table->decimal('tax_amount', 10, 2)->after('subtotal')->default(0);
            $table->decimal('shipping_amount', 10, 2)->after('tax_amount')->default(0);
            
            // Add shipping details
            $table->string('shipping_name')->after('shipping_address')->nullable();
            $table->string('shipping_email')->after('shipping_name')->nullable();
            $table->string('shipping_phone')->after('shipping_email')->nullable();
            $table->string('shipping_city')->after('shipping_phone')->nullable();
            $table->string('shipping_state')->after('shipping_city')->nullable();
            $table->string('shipping_zip')->after('shipping_state')->nullable();
            
            // Make billing_address nullable
            $table->text('billing_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal',
                'tax_amount', 
                'shipping_amount',
                'shipping_name',
                'shipping_email',
                'shipping_phone',
                'shipping_city',
                'shipping_state',
                'shipping_zip'
            ]);
        });
    }
};
