<?php

namespace Appetiser\Notification\Tests\Feature\Controllers\V1\Admin;

use Appetiser\Auth\Models\User;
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
        $users = User::factory(10)->create();
        $admin = User::factory()->create();
        $actor = User::factory()->create();

        $users->each(fn ($user) => $this->createNotification($user, $actor));

        $this->actingAs($admin)
            ->getJson(route('notification.admin.index', [
                'include' => 'actor,notifiable',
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
                        'actor' => ['id'],
                    ],
                ],
            ]);
    }

    private function createNotification(User $user, User $actor)
    {
        $user->notify(new LikeNotification($actor));
    }
}
