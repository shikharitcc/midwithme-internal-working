<?php

use App\Notifications\ChecklistUpdatedNotification;
use App\Notifications\NewChatMessageNotification;
use App\Notifications\PairRequestAcceptedNotification;
use App\Notifications\PairRequestSentNotification;
use App\Notifications\RequestToChatNotification;
use Appetiser\Chat\Models\Channel;
use Appetiser\Notification\Models\Notification;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $notifications = Notification::query()
            ->addSelect([
                'channel_id' => Channel::query()
                    ->select('chat_channels.id')
                    ->where(function ($query) {
                        $query->whereHas('channelRequest', function ($query) {
                            $query->whereHas('sender', function ($query) {
                                $query->whereColumn('model_id', 'notifications.notifiable_id');
                            });
                            $query->whereHas('recipient', function ($query) {
                                $query->whereColumn('model_id', 'notifications.data->actor_id');
                            });
                        });
                        $query->orWhereHas('channelRequest', function ($query) {
                            $query->whereHas('sender', function ($query) {
                                $query->whereColumn('model_id', 'notifications.data->actor_id');
                            });
                            $query->whereHas('recipient', function ($query) {
                                $query->whereColumn('model_id', 'notifications.notifiable_id');
                            });
                        });
                    })
                    ->limit(1),
            ])
            ->get();

        foreach ($notifications as $key => $notification) {
            if ($notification->type === ChecklistUpdatedNotification::class) {
                $notification->update([
                    'data->url' => config('app.frontend_url')."/mums/checklist/{$notification->channel_id}",
                ]);
            } elseif (in_array($notification->type, [
                NewChatMessageNotification::class,
                PairRequestAcceptedNotification::class,
                PairRequestSentNotification::class,
                RequestToChatNotification::class,
            ])) {
                $notification->update([
                    'data->url' => config('app.frontend_url')."/messages?id={$notification->channel_id}",
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
