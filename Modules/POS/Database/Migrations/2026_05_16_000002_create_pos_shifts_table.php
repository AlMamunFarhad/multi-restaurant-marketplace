<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_shifts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('restaurant_id');
            $table->unsignedBigInteger('pos_terminal_id')->nullable();
            $table->unsignedBigInteger('cashier_id'); // restaurant user/staff id (guard-dependent)
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->decimal('opening_cash', 12, 2)->default(0);
            $table->decimal('closing_cash', 12, 2)->nullable();
            $table->decimal('expected_cash', 12, 2)->nullable();
            $table->decimal('variance', 12, 2)->nullable();
            $table->string('status')->default('open'); // open|closed
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['restaurant_id', 'status'], 'pos_shifts_restaurant_status_idx');
            $table->index(['cashier_id', 'status'], 'pos_shifts_cashier_status_idx');
            $table->index(['opened_at'], 'pos_shifts_opened_at_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_shifts');
    }
};

