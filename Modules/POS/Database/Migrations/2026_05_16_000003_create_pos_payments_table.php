<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('restaurant_id');
            $table->unsignedBigInteger('pos_shift_id')->nullable();
            $table->unsignedBigInteger('pos_terminal_id')->nullable();
            $table->unsignedBigInteger('cashier_id')->nullable();
            $table->string('tender_type'); // cash|card_external|bank_transfer|online_gateway|other
            $table->decimal('amount', 12, 2);
            $table->string('currency')->nullable();
            $table->string('reference')->nullable();
            $table->string('status')->default('captured'); // captured|voided|refunded
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['order_id'], 'pos_payments_order_idx');
            $table->index(['restaurant_id', 'created_at'], 'pos_payments_restaurant_created_idx');
            $table->index(['pos_shift_id'], 'pos_payments_shift_idx');
            $table->index(['tender_type'], 'pos_payments_tender_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_payments');
    }
};

