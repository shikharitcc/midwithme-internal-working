<?php

use App\Enums\ChatMessageType;
use Appetiser\Chat\Models\Message;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Message::where('type', ChatMessageType::JSON)
            ->whereIn('data->full_text', [
                'You sent a request to pair with this student midwife.',
            ])
            ->update([
                'is_about_pair_request' => true,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
