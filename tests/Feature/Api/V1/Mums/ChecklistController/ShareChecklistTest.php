<?php

namespace Tests\Feature\Api\V1\Mums\ChecklistController;

use App\Events\ChecklistShared;
use App\Listeners\BroadcastChecklistShared;
use App\Models\Mum;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class ShareChecklistTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    use WithFakeMumPairRequest;

    public function testCanSetToShare(): void
    {
        $user = User::factory()->mum()->create();

        $this->actingAs($user)
            ->patchJson('/api/v1/mums/checklists/share', ['share' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'created_at',
                    'updated_at',
                ],
            ]);

        $mum = Mum::find($user->accountable->id);
        $this->assertTrue($mum->is_checklist_shared == true);
    }

    public function testCanSetToUnshare(): void
    {
        $user = User::factory()->mum()->create();

        $this->actingAs($user)
            ->patchJson('/api/v1/mums/checklists/share', ['share' => true])
            ->assertOk();

        $this->patchJson('/api/v1/mums/checklists/share', ['share' => false])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'created_at',
                    'updated_at',
                ],
            ]);

        $mum = Mum::find($user->accountable->id);
        $this->assertTrue($mum->is_checklist_shared == false);
    }

    public function testCanSetToShareAndTriggerEventWhenPairedWithMidwife(): void
    {
        Event::fake([ChecklistShared::class]);
        Event::assertNothingDispatched();

        $mumUser = User::factory()->mum()->create();
        $studentMidwifeUser = User::factory()->studentMidwife()->create();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $this->actingAs($mumUser)
            ->patchJson('/api/v1/mums/checklists/share', ['share' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'created_at',
                    'updated_at',
                ],
            ]);

        $this->assertTrue($mumUser->accountable->is_checklist_shared == true);

        Event::assertDispatched(function (ChecklistShared $event) use ($mumPairRequest) {
            return $event->mumPairRequest->id === $mumPairRequest->id;
        });

        Event::assertListening(
            expectedEvent: ChecklistShared::class,
            expectedListener: BroadcastChecklistShared::class,
        );
    }

    public function testCanSetToShareAndShouldNotTriggerEventWhenPairRequestDoNotExist(): void
    {
        Event::fake([ChecklistShared::class]);
        Event::assertNothingDispatched();

        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser)
            ->patchJson('/api/v1/mums/checklists/share', ['share' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'created_at',
                    'updated_at',
                ],
            ]);

        $this->assertTrue($mumUser->accountable->is_checklist_shared == true);

        Event::assertNothingDispatched();
    }

    public function testValidation(): void
    {
        $user = User::factory()->mum()->create();

        $this->actingAs($user)
            ->patchJson('/api/v1/mums/checklists/share')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['share']);
    }
}
