<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_receipt_sequences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('restaurant_id');
            $table->date('business_date');
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();

            $table->unique(['restaurant_id', 'business_date'], 'pos_receipt_sequences_restaurant_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_receipt_sequences');
    }
};

