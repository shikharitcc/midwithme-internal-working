<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Chat\PairRequestController;

use App\Enums\ChatChannelStatusType;
use App\Events\MumPairRequestDeclined;
use App\Events\NotificationCreated;
use App\Listeners\BroadcastDeclinedMumPairRequest;
use App\Listeners\BroadcastNotificationToChannel;
use App\Listeners\SendDeclinedAlert;
use App\Listeners\SetMessagesToHidden;
use App\Listeners\SetNotificationsToHidden;
use App\Notifications\PairRequestDeclinedNotification;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class DeclineTest extends TestCase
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
     * @group student-midwife.chat.mum-pair-request.decline
     */
    public function test_student_midwife_can_decline_mum_pair_request()
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([MumPairRequestDeclined::class, NotificationCreated::class]);
        Event::assertNothingDispatched();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertOk();

        $mumPairRequest = $mumPairRequest->fresh();

        $this->assertNotNull($mumPairRequest->declined_at);

        $this->assertDatabaseHas('mum_pair_requests', [
            'id' => $mumPairRequest->id,
        ]);

        $this->assertDatabaseHas('chat_channel_statuses', [
            'channel_id' => $mumPairRequest->channel->id,
            'status' => ChatChannelStatusType::DISABLED,
        ]);

        Event::assertDispatched(function (MumPairRequestDeclined $event) use ($mumPairRequest) {
            return $event->mumPairRequest->id === $mumPairRequest->id &&
                $event->declinedByUser->id === $this->studentMidwifeUser->id;
        });

        Event::assertListening(
            MumPairRequestDeclined::class,
            SendDeclinedAlert::class,
        );

        Event::assertListening(
            MumPairRequestDeclined::class,
            BroadcastDeclinedMumPairRequest::class,
        );

        Event::assertListening(
            MumPairRequestDeclined::class,
            SetMessagesToHidden::class,
        );

        Event::assertListening(
            MumPairRequestDeclined::class,
            SetNotificationsToHidden::class,
        );

        Event::assertListening(
            MumPairRequestDeclined::class,
            SetMessagesToHidden::class,
        );

        Event::assertListening(
            MumPairRequestDeclined::class,
            SetNotificationsToHidden::class,
        );

        Notification::assertSentTo(
            $this->mumUser,
            function (PairRequestDeclinedNotification $notification) use ($mumPairRequest) {
                return $notification->mumPairRequest->id === $mumPairRequest->id
                    && $notification->declinedByUser->id === $this->studentMidwifeUser->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) {
            return $event->notifiable->id === $this->mumUser->id &&
                $event->notificationClass === PairRequestDeclinedNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.decline
     */
    public function test_other_student_midwife_cannot_decline_unowned_mum_pair_request()
    {
        $otherStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($otherStudentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You do not own this pair request.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.decline
     */
    public function test_student_midwife_cannot_decline_already_declined_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->decline($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been declined.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.decline
     */
    public function test_student_midwife_cannot_decline_already_accepted_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been accepted.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.decline
     */
    public function test_student_midwife_cannot_decline_already_unpaired_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->unpair($this->studentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been unpaired.',
            ]);
    }

    /**
     * @group student-midwife.chat
     * @group student-midwife.chat.mum-pair-request.decline
     */
    public function test_student_midwife_should_not_be_able_to_decline_pair_request_if_mum_is_already_paired(): void
    {
        $secondStudentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $channel = $this->createChannel($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser, $channel);

        $secondChannel = $this->createChannel($this->mumUser, $secondStudentMidwifeUser);
        $secondMumPairRequest = $this->createMumPairRequest($this->mumUser, $secondStudentMidwifeUser, $secondChannel);
        $secondMumPairRequest->accept($secondStudentMidwifeUser);

        $this->actingAs($this->studentMidwifeUser);

        $this->assertDatabaseCount('mum_pair_requests', 2);

        $this->deleteJson("/api/v1/student-midwives/chat/pair-request/{$mumPairRequest->id}/decline")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Mum is already paired with another student midwife. You are not allowed to decline this pair request.',
            ]);
    }
}
