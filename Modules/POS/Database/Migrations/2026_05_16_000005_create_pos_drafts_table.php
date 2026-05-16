<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('restaurant_id');
            $table->unsignedBigInteger('pos_terminal_id')->nullable();
            $table->unsignedBigInteger('cashier_id')->nullable();
            $table->string('status')->default('open'); // open|converted|voided
            $table->string('label')->nullable(); // e.g., "Table 4" / "Customer X"
            $table->json('cart_payload'); // products, addons, qty, prices snapshot
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['restaurant_id', 'status'], 'pos_drafts_restaurant_status_idx');
            $table->index(['cashier_id', 'status'], 'pos_drafts_cashier_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_drafts');
    }
};

