<?php
// database/migrations/2024_01_01_000001_create_chat_conversations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chat_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('user_name')->nullable();
            $table->string('user_email')->nullable();
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamp('last_message_at')->nullable();
            $table->boolean('has_unread_admin_messages')->default(false);
            $table->boolean('has_unread_user_messages')->default(false);
            $table->boolean('auto_reply_sent')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chat_conversations');
    }
};