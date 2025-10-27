<?php

namespace Appetiser\Auth\Tests\Feature\Controllers\V1\UserController;

use Appetiser\Auth\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DestroyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    /**
     * @group AuthModule
     */
    public function testAdminCanDeleteUser(): void
    {
        $user = User::factory()
            ->admin()
            ->create();

        Sanctum::actingAs($user);

        $otherUser = User::factory()
            ->create();

        $this->deleteJson("/api/v1/users/{$otherUser->getKey()}")
            ->assertOk();

        $this->assertModelMissing($otherUser);
    }

    /**
     * @group AuthModule
     */
    public function testUserCannotDeleteOtherUser(): void
    {
        $user = User::factory()
            ->create();

        Sanctum::actingAs($user);

        $otherUser = User::factory()
            ->create();

        $this->deleteJson("/api/v1/users/{$otherUser->getKey()}")
            ->assertForbidden();
    }
}
