<?php

namespace Appetiser\Chat\Models\Traits;

use App\Enums\ChatMessageType;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Enums\MessageEvent;
use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Models\Message;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait InteractsWithMessage
{
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'channel_id');
    }

    public function sendMessage(
        User $senderUser,
        string $data,
        ?Collection $attachments = null,
        string $type = ChatMessageType::TEXT,
        string $eventName = MessageEvent::CREATED,
        bool $isOnlyShownToSender = false,
        bool $isOnlyShownToRecipient = false,
    ): Message {
        $message = DB::transaction(function () use ($senderUser, $data, $attachments, $type, $eventName, $isOnlyShownToSender, $isOnlyShownToRecipient) {
            $chatMemberSender = $senderUser->getMemberDetailForChannel($this);

            /** @var Message $message */
            $message = $this->messages()->create([
                'data' => $data,
                'type' => $type,
                'is_only_shown_to_sender' => $isOnlyShownToSender,
                'is_only_shown_to_recipient' => $isOnlyShownToRecipient,
                'sender_type' => $chatMemberSender->getMorphClass(),
                'sender_id' => $chatMemberSender->getKey(),
            ]);

            $this->updateLastActivity();

            $senderUser->updateLastReadAtForChannel($this);

            if (filled($attachments)) {
                $attachments->each(function (Media $attachment) use ($message) {
                    $attachment->move($message, MediaCollectionType::ATTACHMENT);
                });
            }

            $message->load('linkPreview');

            MessageCreated::dispatch($message, $eventName);

            return $message;
        });

        return $message;
    }
}
