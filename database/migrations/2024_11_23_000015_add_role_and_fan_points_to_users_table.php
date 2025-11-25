<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Adds role and fan_rewards_points columns to users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['customer', 'admin', 'super_admin'])->default('customer')->after('email');
            $table->integer('fan_rewards_points')->default(0)->after('password');
            $table->string('avatar')->nullable()->after('fan_rewards_points');
            $table->string('phone')->nullable()->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'fan_rewards_points', 'avatar', 'phone']);
        });
    }
};
