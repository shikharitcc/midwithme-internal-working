<?php

namespace Tests\Feature\Api\V1\Mums\ChecklistController;

use App\Events\NotificationCreated;
use App\Listeners\BroadcastNotificationToChannel;
use App\Models\Checklist;
use App\Models\Mum;
use App\Notifications\ChecklistUpdatedNotification;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class ChangeStatusTest extends TestCase
{
    use RefreshDatabase, WithFakeMumPairRequest, WithFaker;

    public function testCanSetStatusToDoneWithChecklistSharedAndAcceptedPairRequestShouldSendNotification(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        Event::fake([NotificationCreated::class]);
        Event::assertNothingDispatched();

        $checklist = Checklist::factory()->create();

        $mumUser = User::factory()
            ->mum()
            ->create();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $this->actingAs($mumUser);

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $this->patchJson('/api/v1/mums/checklists/share', [
            'share' => true,
        ])
            ->assertOk();

        $this->patchJson('/api/v1/mums/checklists/'.$checklist->id, ['done' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'mum_id',
                    'checklist_id',
                    'created_at',
                    'updated_at',
                    'done_at',
                ],
            ]);

        $mumChecklist = $mumUser->accountable->checklists()->find($checklist->id)->pivot;

        $this->assertTrue($mumChecklist->done_at != null);

        Notification::assertSentTo(
            $studentMidwifeUser,
            function (ChecklistUpdatedNotification $notification) use ($mumChecklist, $mumPairRequest) {
                return $notification->mumChecklist->id === $mumChecklist->id &&
                    $notification->mumPairRequest->id === $mumPairRequest->id;
            }
        );

        Event::assertDispatched(function (NotificationCreated $event) use ($studentMidwifeUser) {
            return $event->notifiable->id === $studentMidwifeUser->id &&
                $event->notificationClass === ChecklistUpdatedNotification::class;
        });

        Event::assertListening(
            expectedEvent: NotificationCreated::class,
            expectedListener: BroadcastNotificationToChannel::class,
        );
    }

    public function testCanSetStatusToDoneButChecklistNotSharedShouldNotSendNotification(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        $checklist = Checklist::factory()->create();

        $mumUser = User::factory()
            ->mum()
            ->create();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $this->actingAs($mumUser);

        $this->createMumPairRequest($mumUser, $studentMidwifeUser);

        $this->patchJson('/api/v1/mums/checklists/'.$checklist->id, ['done' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'mum_id',
                    'checklist_id',
                    'created_at',
                    'updated_at',
                    'done_at',
                ],
            ]);

        $mumChecklist = $mumUser->accountable->checklists()->find($checklist->id)->pivot;

        $this->assertTrue($mumChecklist->done_at != null);

        Notification::assertNotSentTo($studentMidwifeUser, ChecklistUpdatedNotification::class);
    }

    public function testCanSetStatusToDoneButPairRequestDeclinedShouldNotSendNotification(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        $checklist = Checklist::factory()->create();

        $mumUser = User::factory()
            ->mum()
            ->create();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $this->actingAs($mumUser);

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->decline($studentMidwifeUser);

        $this->patchJson('/api/v1/mums/checklists/'.$checklist->id, ['done' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'mum_id',
                    'checklist_id',
                    'created_at',
                    'updated_at',
                    'done_at',
                ],
            ]);

        $mumChecklist = $mumUser->accountable->checklists()->find($checklist->id)->pivot;

        $this->assertTrue($mumChecklist->done_at != null);

        Notification::assertNotSentTo($studentMidwifeUser, ChecklistUpdatedNotification::class);
    }

    public function testCanSetStatusToDoneButPairRequestUnpairedShouldNotSendNotification(): void
    {
        Notification::fake();
        Notification::assertNothingSent();

        $checklist = Checklist::factory()->create();

        $mumUser = User::factory()
            ->mum()
            ->create();

        $studentMidwifeUser = User::factory()
            ->studentMidwife()
            ->create();

        $this->actingAs($mumUser);

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser);
        $mumPairRequest->accept($studentMidwifeUser);

        $mumPairRequest->unpair($mumUser);

        $this->patchJson('/api/v1/mums/checklists/'.$checklist->id, ['done' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'mum_id',
                    'checklist_id',
                    'created_at',
                    'updated_at',
                    'done_at',
                ],
            ]);

        $mumChecklist = $mumUser->accountable->checklists()->find($checklist->id)->pivot;

        $this->assertTrue($mumChecklist->done_at != null);

        Notification::assertNotSentTo($studentMidwifeUser, ChecklistUpdatedNotification::class);
    }

    public function testCanSetStatusToPending(): void
    {
        $checklist = Checklist::factory()->create();
        $user = User::factory()->mum()->create();

        $this->actingAs($user)
            ->patchJson('/api/v1/mums/checklists/'.$checklist->id, ['done' => true])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'mum_id',
                    'checklist_id',
                    'created_at',
                    'updated_at',
                    'done_at',
                ],
            ]);

        $this->actingAs($user)
            ->patchJson('/api/v1/mums/checklists/'.$checklist->id, ['done' => false])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'mum_id',
                    'checklist_id',
                    'created_at',
                    'updated_at',
                    'done_at',
                ],
            ]);

        $mum = Mum::find($user->accountable->id);
        $this->assertTrue($mum->checklists()->find($checklist->id)->pivot->done_at == null);
    }

    public function testValidation(): void
    {
        $checklist = Checklist::factory()->create();
        $user = User::factory()->mum()->create();

        $this->actingAs($user)
            ->patchJson('/api/v1/mums/checklists/'.$checklist->id)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['done']);
    }
}
