<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_terminals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('restaurant_id');
            $table->string('name');
            $table->string('device_id')->nullable();
            $table->string('status')->default('active'); // active|inactive
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['restaurant_id', 'status'], 'pos_terminals_restaurant_status_idx');
            $table->unique(['restaurant_id', 'device_id'], 'pos_terminals_restaurant_device_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_terminals');
    }
};

