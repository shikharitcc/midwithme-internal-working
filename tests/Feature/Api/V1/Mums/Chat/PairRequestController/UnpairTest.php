<?php

namespace Tests\Feature\Api\V1\Mums\Chat\PairRequestController;

use App\Enums\MumPairRequestEvent;
use App\Events\MumPairRequestUnpaired;
use App\Events\NotificationCreated;
use App\Events\PairRequestUpdated;
use App\Listeners\BroadcastNotificationToChannel;
use App\Listeners\BroadcastPairRequestUpdated;
use App\Listeners\BroadcastUnpairedMumPairRequest;
use App\Listeners\SendUnpairedAlert;
use App\Notifications\PairRequestUnpairedNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Enums\ChannelEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class UnpairTest extends TestCase
{
    use RefreshDatabase;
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
     * @group mum.chat.mum-pair-request.unpair
     */
    public function test_mum_can_unpair_pair_request_to_student_midwife()
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([
            MumPairRequestUnpaired::class,
            NotificationCreated::class,
            PairRequestUpdated::class,
        ]);
        Event::assertNothingDispatched();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertOk();

        $mumPairRequest = $mumPairRequest->fresh();

        $this->assertNotNull($mumPairRequest->unpaired_at);

        $this->assertDatabaseHas('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'unpaired_by_id' => $this->mumUser->accountable_id,
            'unpaired_by_type' => $this->mumUser->accountable_type,
        ]);

        Event::assertDispatched(function (MumPairRequestUnpaired $event) use ($mumPairRequest) {
            return $event->mumPairRequest->id === $mumPairRequest->id &&
                $event->unpairedByUser->id === $this->mumUser->id;
        });

        Event::assertListening(
            expectedEvent: MumPairRequestUnpaired::class,
            expectedListener: SendUnpairedAlert::class
        );

        Event::assertListening(
            expectedEvent: MumPairRequestUnpaired::class,
            expectedListener: BroadcastUnpairedMumPairRequest::class
        );

        Notification::assertSentTo(
            $this->studentMidwifeUser,
            function (PairRequestUnpairedNotification $notification) use ($mumPairRequest) {
                return $notification->mumPairRequest->id === $mumPairRequest->id
                    && $notification->unpairedByUser->id === $this->mumUser->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) {
            return $event->notifiable->id === $this->studentMidwifeUser->id &&
                $event->notificationClass === PairRequestUnpairedNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );

        Event::assertListening(
            expectedEvent: PairRequestUpdated::class,
            expectedListener: BroadcastPairRequestUpdated::class,
        );

        Event::assertDispatched(function (PairRequestUpdated $event) use ($mumPairRequest) {
            return $event->notifiable->id === $this->studentMidwifeUser->id &&
                $event->mumPairRequest->id === $mumPairRequest->id &&
                $event->event === MumPairRequestEvent::UNPAIRED;
        });
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.unpair
     */
    public function test_mum_cannot_unpair_not_owned_mum_pair_request()
    {
        $otherMumUser = User::factory()
            ->mum()
            ->create();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $this->actingAs($otherMumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You do not own this pair request.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.unpair
     */
    public function test_mum_cannot_unpair_pending_pair_request()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has not been accepted yet.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.unpair
     */
    public function test_mum_cannot_unpair_already_unpaired_pair_request()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $mumPairRequest->unpair($this->mumUser);

        $this->actingAs($this->mumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been unpaired.',
            ]);
    }

    /**
     * @group mum.chat
     * @group mum.chat.mum-pair-request.unpair
     */
    public function test_mum_cannot_unpair_already_declined_pair_request()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $mumPairRequest->decline($this->studentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->postJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been declined.',
            ]);
    }
}
