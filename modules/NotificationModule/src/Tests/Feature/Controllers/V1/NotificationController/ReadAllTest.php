<?php

namespace Appetiser\Notification\Tests\Feature\Controllers\V1\NotificationController;

use App\Events\ReadAllNotification;
use App\Listeners\BroadcastReadAllNotifications;
use Appetiser\Auth\Models\User;
use Appetiser\Notification\Tests\Notifications\LikeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ReadAllTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group NotificationModule
     * @group NotificationModule.readAll
     */
    public function user_can_read_all_notifications()
    {
        Event::fake([ReadAllNotification::class]);
        Event::assertNothingDispatched();

        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        $unreadNotifications = $user->unreadNotifications;

        $this->actingAs($user)
            ->putJson('/api/v1/notifications/read-all')
            ->assertOk();

        Event::assertDispatched(function (ReadAllNotification $event) use ($user, $unreadNotifications) {
            return $event->notifiable->id === $user->id &&
            count($event->notificationIds) === $unreadNotifications->count();
        });

        Event::assertListening(
            expectedEvent: ReadAllNotification::class,
            expectedListener: BroadcastReadAllNotifications::class,
        );

        $this->assertNotNull($user->notifications[0]->read_at);
        $this->assertNotNull($user->notifications[1]->read_at);
    }

    private function createNotification(User $user, User $actor)
    {
        $user->notify(new LikeNotification($actor));
    }
}
