<?php

use App\Enums\ChatChannelStatusType;
use Appetiser\Chat\Models\Channel;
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
        Schema::create('chat_channel_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('channel_id');
            $table->enum('status', [ChatChannelStatusType::ACTIVE, ChatChannelStatusType::DISABLED])->nullable();
            $table->timestamps();

            $table->foreign('channel_id')->references('id')->on('chat_channels')->onDelete('cascade');
        });

        $channels = Channel::with('mumPairRequest')->get();

        $channels->each(function (Channel $channel) {
            $channel->channelStatuses()->firstOrCreate([
                'status' => ChatChannelStatusType::ACTIVE,
            ]);

            if ($channel->mumPairRequest && $channel->mumPairRequest->isDeclined()) {
                $channel->setStatusDisabled();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_channel_statuses');
    }
};
