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
            $table->decimal('due_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->string('pos_customer_name')->nullable();
            $table->string('pos_customer_phone')->nullable();
            $table->text('pos_customer_address')->nullable();
        });

        Schema::table('pos_shifts', function (Blueprint $table) {
            $table->string('user_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['due_amount', 'paid_amount', 'pos_customer_name', 'pos_customer_phone', 'pos_customer_address']);
        });

        Schema::table('pos_shifts', function (Blueprint $table) {
            $table->dropColumn(['user_name']);
        });
    }
};
