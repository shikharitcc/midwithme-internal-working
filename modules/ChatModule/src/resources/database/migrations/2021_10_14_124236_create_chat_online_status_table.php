<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatOnlineStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chat_online_status', function (Blueprint $table) {
            $table->id();
            $table->morphs('model');
            // $table->enum('status', OnlineStatus::getValues()); // Buggy!
            $table->tinyInteger('status');
            $table->timestampTz('last_active_at')->nullable();

            $table->unique(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chat_online_status');
    }
}
