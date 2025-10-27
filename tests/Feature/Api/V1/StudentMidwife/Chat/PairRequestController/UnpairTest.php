<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Chat\PairRequestController;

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
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.unpair
     */
    public function test_student_midwife_can_unpair_mum_pair_request()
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

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertOk();

        $mumPairRequest = $mumPairRequest->fresh();

        $this->assertNotNull($mumPairRequest->unpaired_at);

        $this->assertDatabaseHas('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'unpaired_by_id' => $this->studentMidwifeUser->accountable_id,
            'unpaired_by_type' => $this->studentMidwifeUser->accountable_type,
        ]);

        Event::assertDispatched(function (MumPairRequestUnpaired $event) use ($mumPairRequest) {
            return $event->mumPairRequest->id === $mumPairRequest->id &&
                $event->unpairedByUser->id === $this->studentMidwifeUser->id;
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
            $this->mumUser,
            function (PairRequestUnpairedNotification $notification) use ($mumPairRequest) {
                return $notification->mumPairRequest->id === $mumPairRequest->id
                    && $notification->unpairedByUser->id === $this->studentMidwifeUser->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) {
            return $event->notifiable->id === $this->mumUser->id &&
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
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.unpair
     */
    public function test_student_midwife_cannot_unpair_not_owned_mum_pair_request()
    {
        $otherStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $this->actingAs($otherStudentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You do not own this pair request.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.unpair
     */
    public function test_student_midwife_cannot_unpair_pending_mum_pair_request()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has not been accepted yet.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.unpair
     */
    public function test_student_midwife_cannot_unpair_already_unpaired_mum_pair_request()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $mumPairRequest->unpair($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been unpaired.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.unpair
     */
    public function test_student_midwife_cannot_unpair_already_declined_mum_pair_request()
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $mumPairRequest->decline($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/unpair")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been declined.',
            ]);
    }
}
