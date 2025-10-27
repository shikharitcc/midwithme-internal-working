<?php

namespace Appetiser\Notification\Tests\Feature\Controllers\V1;

use Appetiser\Auth\Models\User;
use Appetiser\Notification\Models\Notification;
use Appetiser\Notification\Tests\Notifications\LikeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group NotificationModule
     */
    public function it_shows_the_list_of_notifications()
    {
        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->createNotification($user, $actor);

        $this->actingAs($user)
            ->getJson(route('notification.index', [
                'include' => 'notifiable',
            ]))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'type',
                        'message',
                        'read_at',
                        'notifiable' => ['id'],
                        'actor' => ['id', 'avatar'],
                    ],
                ],
            ]);
    }

    /**
     * @test
     *
     * @group NotificationModule
     */
    public function it_can_filter_the_notifications_today()
    {
        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->travel(-1)->day();

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        $this->travelBack();

        $this->createNotification($user, $actor);

        $this->actingAs($user)
            ->getJson(route('notification.index', [
                'filter[today]' => true,
            ]))
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->assertDatabaseCount('notifications', 3);
    }

    /**
     * @test
     *
     * @group NotificationModule
     */
    public function it_can_filter_the_notifications_this_week()
    {
        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->travelTo(now()->subWeek());

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        $this->travelBack();
        $this->travelTo(now()->startOfWeek());

        $this->createNotification($user, $actor);

        $this->travelBack();

        $this->createNotification($user, $actor);

        $this->actingAs($user)
            ->getJson(route('notification.index', [
                'filter[this_week]' => true,
            ]))
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->assertDatabaseCount('notifications', 5);
    }

    /**
     * @test
     *
     * @group NotificationModule
     */
    public function it_can_filter_the_notifications_by_date_range()
    {
        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->travelTo(now()->subWeek());

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        $this->travelBack();

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        $range = now()->startOfWeek()->format('Y-m-d').','.now()->format('Y-m-d');

        $this->actingAs($user)
            ->getJson(route('notification.index', [
                'filter[date_between]' => $range,
            ]))
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->assertDatabaseCount('notifications', 5);
    }

    /**
     * @test
     *
     * @group NotificationModule
     */
    public function it_can_filter_read_and_unread_notifications()
    {
        $user = User::factory()->create();
        $actor = User::factory()->create();

        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);
        $this->createNotification($user, $actor);

        /** @var Notification */
        $notification = $user->notifications->first();
        $notification->markAsRead();

        $this->actingAs($user)
            ->getJson(route('notification.index', [
                'filter[read]' => true,
            ]))
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->actingAs($user)
            ->getJson(route('notification.index', [
                'filter[read]' => false,
            ]))
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->assertDatabaseCount('notifications', 3);
    }

    /**
     * @test
     *
     * @group NotificationModule
     */
    public function it_throws_an_error_when_the_user_is_unauathenticated()
    {
        $this->getJson(route('notification.index'))
            ->assertUnauthorized();
    }

    private function createNotification(User $user, User $actor)
    {
        $user->notify(new LikeNotification($actor));
    }
}
