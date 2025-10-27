<?php

namespace Appetiser\Chat\Modules\Tests\Controllers\MessagesController;

use App\Enums\ChatChannelStatusType;
use App\Events\ChatAccepted;
use App\Events\FirstMessageSent;
use App\Events\NewMessageToMum;
use App\Events\NewMessageToStudentMidwife;
use App\Events\NotificationCreated;
use App\Events\SubscribeReminderEvent;
use App\Listeners\BroadcastMessageRequest;
use App\Listeners\BroadcastNotificationToChannel;
use App\Listeners\SendAwaitingResponseChatAlertToMum;
use App\Listeners\SendCanNowChatAlertToStudentMidwife;
use App\Listeners\SendNewMessageNotificationToMum;
use App\Listeners\SendNewMessageNotificationToStudentMidwife;
use App\Listeners\SendRepliedConnectionRequestToMum;
use App\Listeners\SendRequestToChatNotification;
use App\Listeners\SendSubscriptionNotification;
use App\Listeners\SubscribeReminderListener;
use App\Models\MumPairRequest;
use App\Notifications\NewChatMessageNotification;
use App\Notifications\RequestToChatNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Enums\ChannelType;
use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Notifications\NewMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class StoreTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeMumPairRequest;

    /**
     * @group chat
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_mum_can_send_first_chat_message(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([FirstMessageSent::class, MessageCreated::class, NotificationCreated::class, SubscribeReminderEvent::class]);
        Event::assertNothingDispatched();

        $mumUser = $this->createMumUser(actingAs: true);
        $studentMidwifeUser = $this->createStudentMidwifeUser();

        $dataMessage = (new Message)->defaultMessage($studentMidwifeUser->primary_name);

        /** @var Channel $channel */
        $channel = $this->createChannel($mumUser, $studentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => $dataMessage,
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        Event::assertDispatched(MessageCreated::class, 1);

        $adminMember = $channel->getPrivateChannelAdmin();

        $this->assertDatabaseHas('chat_messages', [
            'data' => $dataMessage,
            'sender_type' => $adminMember->getMorphClass(),
            'sender_id' => $adminMember->getKey(),
            'channel_id' => $channel->id,
        ]);

        Event::assertDispatched(function (FirstMessageSent $event) use ($message) {
            return $event->message->id === $message->id;
        });

        
        Event::assertListening(
            FirstMessageSent::class,
            BroadcastMessageRequest::class
        );
        
        Event::assertListening(
            FirstMessageSent::class,
            SendAwaitingResponseChatAlertToMum::class
        );

        Event::assertListening(
            FirstMessageSent::class,
            SendRequestToChatNotification::class
        );

        Event::assertListening(
            FirstMessageSent::class,
            SendSubscriptionNotification::class
        );
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_student_midwife_can_respond_to_chat_request_from_mum_with_first_response_events(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([ChatAccepted::class, MessageCreated::class, NotificationCreated::class, NewMessageToMum::class]);
        Event::assertNothingDispatched();

        $mumUser = $this->createMumUser();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        $this->actingAs($mumUser);

        /** @var Channel $channel */
        $channel = $this->createChannel($mumUser, $studentMidwifeUser);

        $this->createFirstMessage($channel, $studentMidwifeUser->primary_name);

        Event::assertDispatched(MessageCreated::class, 2);

        $this->actingAs($studentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        Event::assertDispatched(MessageCreated::class, 3);

        Event::assertDispatched(function (ChatAccepted $event) use ($message) {
            return $event->message->id === $message->id;
        });

        Event::assertListening(
            ChatAccepted::class,
            SendCanNowChatAlertToStudentMidwife::class
        );

        Event::assertListening(
            ChatAccepted::class,
            SendRepliedConnectionRequestToMum::class
        );

        Notification::assertSentTo(
            $mumUser,
            function (NewChatMessageNotification $notification) use ($message) {
                return $notification->message->id === $message->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) use ($mumUser) {
            return $event->notifiable->id === $mumUser->id &&
                $event->notificationClass === NewChatMessageNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );

        Event::assertNotDispatched(NewMessageToMum::class);
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_student_midwife_can_respond_chat_from_mum_with_new_message_events(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([ChatAccepted::class, MessageCreated::class, NotificationCreated::class, NewMessageToMum::class]);
        Event::assertNothingDispatched();

        $mumUser = $this->createMumUser();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        $this->actingAs($mumUser);

        /** @var Channel $channel */
        $channel = $this->createChannel($mumUser, $studentMidwifeUser);

        $this->createFirstMessage($channel, $studentMidwifeUser->primary_name);

        Event::assertDispatched(MessageCreated::class, 2);

        $this->actingAs($studentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        Event::assertDispatched(MessageCreated::class, 3);

        Event::assertDispatched(function (ChatAccepted $event) use ($message) {
            return $event->message->id === $message->id;
        });

        Event::assertListening(
            ChatAccepted::class,
            SendCanNowChatAlertToStudentMidwife::class
        );

        Event::assertListening(
            ChatAccepted::class,
            SendRepliedConnectionRequestToMum::class
        );

        Notification::assertSentTo(
            $mumUser,
            function (NewChatMessageNotification $notification) use ($message) {
                return $notification->message->id === $message->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) use ($mumUser) {
            return $event->notifiable->id === $mumUser->id &&
                $event->notificationClass === NewChatMessageNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );

        Event::assertNotDispatched(NewMessageToMum::class);

        $response = $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        Event::assertListening(
            NewMessageToMum::class,
            SendNewMessageNotificationToMum::class
        );

        Event::assertDispatched(function (NewMessageToMum $event) use ($message, $studentMidwifeUser) {
            return $event->message->id === $message->id &&
                $event->senderUser->id === $studentMidwifeUser->id;
        });
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_mum_can_respond_chat_from_student_midwife_with_new_message_events(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([ChatAccepted::class, MessageCreated::class, NotificationCreated::class, NewMessageToStudentMidwife::class]);
        Event::assertNothingDispatched();

        $mumUser = $this->createMumUser();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        $this->actingAs($mumUser);

        /** @var Channel $channel */
        $channel = $this->createChannel($mumUser, $studentMidwifeUser);

        $this->createFirstMessage($channel, $studentMidwifeUser->primary_name);

        Event::assertDispatched(MessageCreated::class, 2);

        $this->actingAs($studentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        Event::assertDispatched(MessageCreated::class, 3);

        Event::assertDispatched(function (ChatAccepted $event) use ($message) {
            return $event->message->id === $message->id;
        });

        $this->actingAs($mumUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        Event::assertDispatched(MessageCreated::class, 4);

        Notification::assertSentTo(
            $studentMidwifeUser,
            function (NewChatMessageNotification $notification) use ($message) {
                return $notification->message->id === $message->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) use ($studentMidwifeUser) {
            return $event->notifiable->id === $studentMidwifeUser->id &&
                $event->notificationClass === NewChatMessageNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );

        Event::assertListening(
            NewMessageToStudentMidwife::class,
            SendNewMessageNotificationToStudentMidwife::class
        );
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_student_midwife_not_subscribed_cannot_respond_to_chat_request_from_mum(): void
    {
        $mumUser = $this->createMumUser();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $this->actingAs($mumUser);

        /** @var Channel $channel */
        $channel = $this->createChannel($mumUser, $studentMidwifeUser);

        $this->createFirstMessage($channel, $studentMidwifeUser->primary_name);

        $this->actingAs($studentMidwifeUser);

        $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertForbidden()
            ->assertJson([
                'message' => 'You are not subscribed.'
            ]);
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_any_user_sends_a_message_the_third_time_wont_sent_any_event_alerts(): void
    {
        $this->markTestSkipped('deprecated. it will now send event on new messages after accepted.');

        $mumUser = $this->createMumUser();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        $this->actingAs($mumUser);

        /** @var Channel $channel */
        $channel = $this->createChannel($mumUser, $studentMidwifeUser);

        $this->createFirstMessage($channel, $studentMidwifeUser->primary_name);

        $this->actingAs($studentMidwifeUser);

        $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => true,
                ],
            ]);

        $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => 'Hi!',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'has_events_sent' => false,
                ],
            ]);
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_mum_can_reactivate_disabled_channel_by_sending_new_message(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([FirstMessageSent::class, MessageCreated::class, NotificationCreated::class]);
        Event::assertNothingDispatched();

        $mumUser = $this->createMumUser(actingAs: true);
        $studentMidwifeUser = $this->createStudentMidwifeUser();

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);

        /** @var Channel $channel */
        $channel = $mumPairRequest->channel;

        $channel->acceptChatRequest();

        $this->assertDatabaseCount('chat_channel_statuses', 1);

        $dataMessage = (new Message)->defaultMessage($studentMidwifeUser->primary_name);

        $this->assertDatabaseHas('chat_channel_statuses', [
            'channel_id' => $mumPairRequest->channel->id,
            'status' => ChatChannelStatusType::ACTIVE,
        ]);

        $this->actingAs($studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertOk();

        $this->assertDatabaseHas('chat_channel_statuses', [
            'channel_id' => $mumPairRequest->channel->id,
            'status' => ChatChannelStatusType::DISABLED,
        ]);
        $this->assertDatabaseCount('chat_channel_statuses', 2);

        $this->actingAs($mumUser);

        $response = $this->postJson("/api/v1/chat/channels/{$mumPairRequest->channel->id}/messages", [
            'data' => $dataMessage,
        ]);

        $messageId = $response->json()['data']['message']['id'];

        $message = Message::find($messageId);

        $this->assertDatabaseHas('chat_channel_statuses', [
            'channel_id' => $mumPairRequest->channel->id,
            'status' => ChatChannelStatusType::ACTIVE,
        ]);

        $this->assertDatabaseCount('chat_channel_statuses', 3);

        $this->assertNull($mumPairRequest->channel->channelRequest->first()->accepted_at);

        Event::assertDispatched(FirstMessageSent::class, 1);

        Event::assertListening(
            FirstMessageSent::class,
            BroadcastMessageRequest::class
        );
        
        Event::assertListening(
            FirstMessageSent::class,
            SendAwaitingResponseChatAlertToMum::class
        );

        Event::assertListening(
            FirstMessageSent::class,
            SendRequestToChatNotification::class
        );

        Event::assertListening(
            FirstMessageSent::class,
            SendSubscriptionNotification::class
        );
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_student_midwife_cannot_send_message_if_chat_disabled(): void
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);

        $dataMessage = (new Message)->defaultMessage($studentMidwifeUser->primary_name);

        $this->actingAs($studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertOk();

        $this->postJson("/api/v1/chat/channels/{$mumPairRequest->channel->id}/messages", [
            'data' => $dataMessage,
        ])
            ->assertForbidden()
            ->assertJson([
                'message' => 'This chat is disabled.',
            ]);
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_mum_can_send_message_to_paired_student_midwife(): void
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$mumPairRequest->channel->id}/messages", [
            'data' => 'test',
        ]);

        $response->assertOk();
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_mum_should_not_be_able_to_send_message_to_another_student_midwife_not_paired_with_her(): void
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        $secondStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $channelWithSecondStudentMidwife = $this->createChannel($mumUser, $secondStudentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channelWithSecondStudentMidwife->id}/messages", [
            'data' => 'test',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'message' => 'You are not allowed to send messages to this channel.',
            ]);
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_student_midwife_should_able_to_send_message_to_a_paired_mum(): void
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $this->actingAs($studentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$mumPairRequest->channel->id}/messages", [
            'data' => 'test',
        ]);

        $response->assertOk();
    }

    /**
     * @group chat.messages
     * @group chat.messages.store
     */
    public function test_student_midwife_should_not_be_able_to_send_message_to_a_paired_mum(): void
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        $secondStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->withSubscription('active')
            ->create();

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $channelWithSecondStudentMidwifeUser = $this->createChannel($mumUser, $secondStudentMidwifeUser);
        $this->createFirstMessage($channelWithSecondStudentMidwifeUser, $studentMidwifeUser->primary_name);

        $this->actingAs($secondStudentMidwifeUser);

        $response = $this->postJson("/api/v1/chat/channels/{$channelWithSecondStudentMidwifeUser->id}/messages", [
            'data' => 'test',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'message' => 'Mum is already paired with another student midwife. You are not allowed to send messages to this channel.',
            ]);
    }

    private function createChannel(User $mumUser, User $studentMidwifeUser): Channel
    {
        $response = $this->postJson('/api/v1/chat/channels', [
            'user_id' => [
                $mumUser->id,
                $studentMidwifeUser->id,
            ],
            'type' => ChannelType::DIRECT,
        ]);

        $channelId = $response->json()['data']['id'];

        return Channel::find($channelId);
    }

    private function createFirstMessage(Channel $channel, $primaryName): Message
    {
        $dataMessage = (new Message)->defaultMessage($primaryName);

        $this->postJson("/api/v1/chat/channels/{$channel->id}/messages", [
            'data' => $dataMessage,
        ]);

        return Message::latest()->first();
    }
}
