<?php

namespace Tests\Feature\Api\V1\Mums\PairRequestController\Chat;

use App\Events\MumPairRequestCancelled;
use App\Listeners\BroadcastCancelledPairRequest;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class CancelTest extends TestCase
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

    public function test_mum_can_cancel_pair_request_successfully(): void
    {
        Event::fake([MumPairRequestCancelled::class]);
        Event::assertNothingDispatched();

        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->deleteJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/cancel")
            ->assertOk();

        $this->assertDatabaseMissing('mum_pair_requests', [
            'id' => $mumPairRequest->id,
        ]);

        Event::assertDispatched(function (MumPairRequestCancelled $event) use ($mumPairRequest) {
            return $event->channel->id === $mumPairRequest->channel->id &&
                $event->cancelledByUser->id === $this->mumUser->id;
        });

        Event::assertListening(
            expectedEvent: MumPairRequestCancelled::class,
            expectedListener: BroadcastCancelledPairRequest::class,
        );
    }

    public function test_other_mum_not_owned_by_her_cannot_cancel_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $anotherMumUser = User::factory()
            ->mum()
            ->create();

        $this->actingAs($anotherMumUser);

        $this->deleteJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/cancel")
            ->assertForbidden()
            ->assertJson([
                'message' => 'You do not own this pair request.',
            ]);
    }

    public function test_mum_cannot_cancel_already_declined_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->decline($this->studentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->deleteJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/cancel")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been declined.',
            ]);
    }

    public function test_mum_cannot_cancel_already_accepted_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);
        $mumPairRequest->accept($this->studentMidwifeUser);

        $this->actingAs($this->mumUser);

        $this->deleteJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/cancel")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been accepted.',
            ]);
    }

    public function test_mum_cannot_cancel_already_unpaired_pair_request(): void
    {
        $mumPairRequest = $this->createMumPairRequest($this->mumUser, $this->studentMidwifeUser);

        $mumPairRequest->accept($this->studentMidwifeUser);

        $mumPairRequest->unpair($this->mumUser);

        $this->actingAs($this->mumUser);

        $this->deleteJson("/api/v1/mums/chat/pair-request/{$mumPairRequest->id}/cancel")
            ->assertForbidden()
            ->assertJson([
                'message' => 'Pair request has already been unpaired.',
            ]);
    }
}
