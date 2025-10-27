<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Chat\PairRequestController;

use App\Enums\MumPairRequestEvent;
use App\Events\MumPairRequestAccepted;
use App\Events\NotificationCreated;
use App\Events\PairRequestUpdated;
use App\Listeners\BroadcastAcceptedMumPairRequest;
use App\Listeners\BroadcastNotificationToChannel;
use App\Listeners\BroadcastPairRequestUpdated;
use App\Listeners\SendCongratsAlert;
use App\Notifications\PairRequestAcceptedNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Enums\ChannelEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class AcceptTest extends TestCase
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
     * @group student-midwife.chat.mum-pair-request.accept
     */
    public function test_student_midwife_can_accept_mum_pair_request(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([
            MumPairRequestAccepted::class,
            NotificationCreated::class,
            PairRequestUpdated::class,
        ]);
        Event::assertNothingDispatched();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/accept")
            ->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $mumPairRequest->id,
                    'mum_id' => $this->mumUser->accountable_id,
                    'student_midwife_id' => $this->studentMidwifeUser->accountable_id,
                ],
            ]);

        $mumPairRequest = $mumPairRequest->fresh();

        $this->assertNotNull($mumPairRequest->accepted_at);

        $this->assertDatabaseHas('mum_pair_requests', [
            'id' => $mumPairRequest->id,
            'mum_id' => $this->mumUser->accountable_id,
            'student_midwife_id' => $this->studentMidwifeUser->accountable_id,
            'accepted_at' => $mumPairRequest->accepted_at,
        ]);

        $this->assertDatabaseCount('mum_pair_requests', 1);

        Event::assertDispatched(function (MumPairRequestAccepted $event) use ($mumPairRequest) {
            return $event->mumPairRequest->id === $mumPairRequest->id &&
                $event->acceptedByUser->id === $this->studentMidwifeUser->id;
        });

        Event::assertListening(
            expectedEvent: MumPairRequestAccepted::class,
            expectedListener: SendCongratsAlert::class
        );

        Event::assertListening(
            expectedEvent: MumPairRequestAccepted::class,
            expectedListener: BroadcastAcceptedMumPairRequest::class
        );

        Notification::assertSentTo(
            $this->mumUser,
            function (PairRequestAcceptedNotification $notification) use ($mumPairRequest) {
                return $notification->mumPairRequest->id === $mumPairRequest->id
                    && $notification->acceptedByUser->id === $this->studentMidwifeUser->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) {
            return $event->notifiable->id === $this->mumUser->id &&
                $event->notificationClass === PairRequestAcceptedNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );

        Event::assertListening(
            expectedEvent: PairRequestUpdated::class,
            expectedListener: BroadcastPairRequestUpdated::class
        );

        Event::assertDispatched(function (PairRequestUpdated $event) use ($mumPairRequest) {
            return $event->notifiable->id === $this->studentMidwifeUser->id &&
                $event->mumPairRequest->id === $mumPairRequest->id &&
                $event->event === MumPairRequestEvent::ACCEPTED;
        });
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.accept
     */
    public function test_student_midwife_cannot_accept_not_owned_mum_pair_request(): void
    {
        $otherStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($otherStudentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/accept")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You do not own this pair request.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.accept
     */
    public function test_student_midwife_cannot_accept_already_accepted_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/accept")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been accepted.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.accept
     */
    public function test_student_midwife_cannot_accept_already_declined_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->decline($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/accept")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been declined.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.accept
     */
    public function test_student_midwife_should_not_be_able_to_accept_pair_request_if_mum_is_already_paired(): void
    {
        $secondStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser, $channel);

        $secondChannel = $this->createChannel($this->mumUser, $secondStudentMidwifeUser);
        $secondMumPairRequest = $this->createMumPairRequest($this->mumUser, $secondStudentMidwifeUser, $secondChannel);

        $this->actingAs($secondStudentMidwifeUser);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$secondMumPairRequest->id}/accept")
            ->assertOk();

        $this->actingAs($this->studentMidwifeUser);

        $this->assertDatabaseCount('mum_pair_requests', 2);

        $this->postJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/accept")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Mum is already paired with another student midwife. You are not allowed to accept this pair request.',
            ]);
    }
}
