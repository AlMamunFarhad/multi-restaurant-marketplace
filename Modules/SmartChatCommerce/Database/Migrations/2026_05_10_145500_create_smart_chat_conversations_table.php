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
        Schema::create('smart_chat_conversations', function (Blueprint $bluePrint) {
            $bluePrint->id();
            $bluePrint->unsignedBigInteger('user_id')->nullable();
            $bluePrint->unsignedBigInteger('restaurant_id')->nullable();
            $bluePrint->string('status')->default('active');
            $bluePrint->unsignedBigInteger('last_message_id')->nullable();
            $bluePrint->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_chat_conversations');
    }
};
