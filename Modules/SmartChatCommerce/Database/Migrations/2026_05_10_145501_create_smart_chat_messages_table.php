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
        Schema::create('smart_chat_messages', function (Blueprint $bluePrint) {
            $bluePrint->id();
            $bluePrint->unsignedBigInteger('conversation_id');
            $bluePrint->string('sender_type'); // user, system, restaurant
            $bluePrint->unsignedBigInteger('sender_id')->nullable();
            $bluePrint->text('message')->nullable();
            $bluePrint->string('type')->default('text'); // text, product, order, system
            $bluePrint->json('metadata')->nullable();
            $bluePrint->timestamps();

            $bluePrint->foreign('conversation_id')->references('id')->on('smart_chat_conversations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('smart_chat_messages');
    }
};
