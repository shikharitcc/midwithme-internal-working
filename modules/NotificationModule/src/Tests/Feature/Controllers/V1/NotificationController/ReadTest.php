<?php

namespace Appetiser\Notification\Tests\Feature\Controllers\V1\NotificationController;

use App\Events\ReadAllNotification;
use App\Listeners\BroadcastReadAllNotifications;
use Appetiser\Auth\Models\User;
use Appetiser\Notification\Tests\Notifications\LikeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ReadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group NotificationModule
     * @group NotificationModule.read
     */
    public function user_can_read_all_notifications()
    {
        Event::fake([ReadAllNotification::class]);
        Event::assertNothingDispatched();

        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        $notificationIds = $user->notifications->pluck('id');

        $response = $this->actingAs($user)
            ->putJson('/api/v1/notifications/read', [
                'notification_ids' => $notificationIds,
            ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'unread_notification_count',
                    'updated_notifications',
                ],
            ])
            ->assertJsonCount(2, 'data.updated_notifications');

        Event::assertDispatched(function (ReadAllNotification $event) use ($user, $notificationIds) {
            return $event->notifiable->id === $user->id &&
            count($event->notificationIds) === $notificationIds->count();
        });

        Event::assertListening(
            expectedEvent: ReadAllNotification::class,
            expectedListener: BroadcastReadAllNotifications::class,
        );

        $user = $user->fresh();

        $this->assertNotNull($user->notifications[0]->read_at);
        $this->assertNotNull($user->notifications[1]->read_at);
    }

    private function createNotification(User $user, User $actor)
    {
        $user->notify(new LikeNotification($actor));
    }
}
