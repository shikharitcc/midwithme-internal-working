<?php

namespace Tests\Feature\Api\V1\StudentMidwife\StudentMidwifeTutorialNavigationController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @group studentMidwife
     * @group studentMidwife.setTutorialNavigation
     */
    public function test_student_midwife_can_update_tutorial_navigation_to_done(): void
    {
        $studentMidwifeUser = User::factory()->studentMidwife()->create();

        $this->actingAs($studentMidwifeUser);

        $this->putJson('/api/v1/student-midwives/tutorial-navigation', [
                'is_tutorial_navigation_done' => true,
            ])
            ->assertOk();

        $this->assertTrue($studentMidwifeUser->accountable->is_tutorial_navigation_done);
    }

    /**
     * @group studentMidwife
     * @group studentMidwife.setTutorialNavigation
     */
    public function test_student_midwife_can_update_tutorial_navigation_to_undone(): void
    {
        $studentMidwifeUser = User::factory()->studentMidwife()->create();

        $this->actingAs($studentMidwifeUser);

        $this->putJson('/api/v1/student-midwives/tutorial-navigation', [
                'is_tutorial_navigation_done' => false,
            ])
            ->assertOk();

        $this->assertFalse($studentMidwifeUser->accountable->is_tutorial_navigation_done);
    }
}
