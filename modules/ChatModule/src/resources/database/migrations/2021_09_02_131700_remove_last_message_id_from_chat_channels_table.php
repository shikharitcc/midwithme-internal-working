<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveLastMessageIdFromChatChannelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('chat_channels', 'last_message_id')) {
            Schema::table('chat_channels', function (Blueprint $table) {
                $table->dropColumn('last_message_id');
            });
        }
    }
}
