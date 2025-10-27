<?php

namespace Tests\Feature\Api\V1\Mums\Chat\PairRequestController;

use App\Events\NotificationCreated;
use App\Events\PairRequestSent;
use App\Listeners\BroadcastNotificationToChannel;
use App\Listeners\BroadcastPairRequestToChannel;
use App\Listeners\BroadcastRequestToPairToStudentMidwife;
use App\Listeners\SendPairRequestAlertToMum;
use App\Notifications\PairRequestSentNotification;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Api\V1\Traits\WithFakeChatChannel;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;
    use WithFakeChatChannel;
    use WithFakeMumPairRequest;

    private User $mumUser;

    private User $studentMidwifeUser;

    public function setUp(): void
    {
        parent::setUp();

        $this->mumUser = User::factory()
            ->mum()
            ->create();

        $this->studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_mum_can_send_pair_request_to_student_midwife_successfully()
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([PairRequestSent::class, NotificationCreated::class]);
        Event::assertNothingDispatched();

        $this->actingAs($this->mumUser);

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);

        $this->acceptChannelRequest($channel);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$channel->id}")
            ->assertCreated()
            ->assertJson([
                'data' => [
                    'channel_id' => $channel->id,
                    'mum_id' => $this->mumUser->accountable_id,
                    'student_midwife_id' => $this->studentMidwifeUser->accountable_id,
                ],
            ]);

        $this->assertDatabaseHas('mum_pair_requests', [
            'channel_id' => $channel->id,
            'mum_id' => $this->mumUser->accountable_id,
            'student_midwife_id' => $this->studentMidwifeUser->accountable_id,
            'accepted_at' => null,
            'declined_at' => null,
            'unpaired_at' => null,
        ]);

        $mumPairRequest = $channel->mumPairRequest;

        Event::assertDispatched(function (PairRequestSent $event) use ($mumPairRequest) {
            return $event->mumPairRequest->id === $mumPairRequest->id;
        });

        Event::assertListening(
            expectedEvent: PairRequestSent::class,
            expectedListener: SendPairRequestAlertToMum::class,
        );

        Event::assertListening(
            expectedEvent: PairRequestSent::class,
            expectedListener: BroadcastRequestToPairToStudentMidwife::class,
        );

        Event::assertListening(
            expectedEvent: PairRequestSent::class,
            expectedListener: BroadcastPairRequestToChannel::class,
        );

        Notification::assertSentTo(
            $this->studentMidwifeUser,
            function (PairRequestSentNotification $notification) use ($mumPairRequest) {
                return $notification->mumPairRequest->id === $mumPairRequest->id
                    && $notification->mumUser->id === $this->mumUser->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) {
            return $event->notifiable->id === $this->studentMidwifeUser->id &&
                $event->notificationClass === PairRequestSentNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_authenticated_user_mum_cannot_send_pair_request_if_she_is_not_in_chat_channel()
    {
        $anotherMumUser = User::factory()
            ->mum()
            ->create();

        $this->actingAs($anotherMumUser);

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);

        $this->acceptChannelRequest($channel);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$channel->id}")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You are not a member of this channel.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_mum_cannot_send_pair_request_to_a_user_that_is_not_a_student_midwife_member_in_channel()
    {
        $this->actingAs($this->mumUser);

        $anotherMum = User::factory()
            ->mum()
            ->create();

        $channel = $this->createChannel($this->mumUser, $anotherMum);

        $this->acceptChannelRequest($channel);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$channel->id}")
            ->assertForbidden()
            ->assertJson([
                'message' => 'The other member of this channel is not a student midwife.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_mum_cannot_send_another_pair_request_in_the_same_channel()
    {
        $this->actingAs($this->mumUser);

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);

        $this->acceptChannelRequest($channel);

        $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser, $channel);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$channel->id}")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request on this channel already exist.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_mum_cannot_send_pair_request_if_chat_request_not_yet_accepted()
    {
        $this->actingAs($this->mumUser);

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$channel->id}")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Chat request has not been accepted yet.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_mum_cannot_send_pair_request_if_chat_request_is_disabled()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->acceptChannelRequest($mumPairRequest->channel);

        $this->actingAs($this->studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertOk();

        $this->actingAs($this->mumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$mumPairRequest->channel->id}")
            ->assertForbidden()
            ->assertJson([
                'message' => 'This chat is disabled.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.create
     */
    public function test_mum_should_not_be_able_to_send_pair_request_to_other_midwife_if_already_paired()
    {
        $secondStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $secondChannel = $this->createChannel($this->mumUser, $secondStudentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/create/{$secondChannel->id}")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You are already paired with other student midwife.',
            ]);
    }
}
