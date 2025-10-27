<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatChannelRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chat_channel_request', function (Blueprint $table) {
            $table->foreignId('channel_id')->constrained('chat_channels')->onDelete('cascade');
            $table->foreignId('sender_id')->constrained('chat_members')->onDelete('cascade');
            $table->foreignId('recipient_id')->constrained('chat_members')->onDelete('cascade');
            $table->timestamp('accepted_at')->nullable();

            $table->primary(['channel_id', 'sender_id', 'recipient_id']);

            $table->timestamps(); // 👈 add this
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chat_channel_request');
    }
}
