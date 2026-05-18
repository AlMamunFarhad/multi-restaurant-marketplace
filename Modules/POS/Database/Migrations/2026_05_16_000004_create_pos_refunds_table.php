<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('restaurant_id');
            $table->unsignedBigInteger('pos_shift_id')->nullable();
            $table->unsignedBigInteger('pos_terminal_id')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable(); // cashier/admin id
            $table->decimal('refund_amount', 12, 2);
            $table->string('refund_method')->nullable(); // cash|card_external|bank_transfer|other
            $table->string('status')->default('processed'); // processed|voided
            $table->string('reason')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['order_id'], 'pos_refunds_order_idx');
            $table->index(['restaurant_id', 'processed_at'], 'pos_refunds_restaurant_processed_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_refunds');
    }
};

