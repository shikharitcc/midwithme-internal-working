<?php

namespace Tests\Feature\Api\V1\Mums\MumTutorialNavigationController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @group mum
     * @group mum.setTutorialNavigation
     */
    public function test_mum_can_update_tutorial_navigation_to_done(): void
    {
        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser);

        $this->putJson('/api/v1/mums/tutorial-navigation', [
                'is_tutorial_navigation_done' => true,
            ])
            ->assertOk();

        $this->assertTrue($mumUser->accountable->is_tutorial_navigation_done);
    }

    /**
     * @group mum
     * @group mum.setTutorialNavigation
     */
    public function test_mum_can_update_tutorial_navigation_to_undone(): void
    {
        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser);

        $this->putJson('/api/v1/mums/tutorial-navigation', [
                'is_tutorial_navigation_done' => false,
            ])
            ->assertOk();

        $this->assertFalse($mumUser->accountable->is_tutorial_navigation_done);
    }
}
