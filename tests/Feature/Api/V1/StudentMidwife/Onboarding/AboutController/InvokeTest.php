<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Onboarding\AboutController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    private User $user;

    private string $about;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->studentMidwife()
            ->create();

        $this->about = $this->faker->realText();
    }

    public function test_student_midwife_can_set_about()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/about', [
            'about' => $this->about,
        ])
            ->assertOk()
            ->assertJsonStructure(
                [
                    'data' => [
                        'id',
                        'full_name',
                        'first_name',
                        'last_name',
                        'email',
                        'account' => [
                            'id',
                            'university',
                            'about',
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('student_midwives', [
            'id' => $this->user->accountable_id,
            'about' => $this->about,
            'has_onboarding_about' => true,
        ]);
    }

    public function test_unauthorized_should_error()
    {
        $this->postJson('/api/v1/student-midwives/onboarding/about', [
            'about' => $this->about,
        ])
            ->assertUnauthorized();
    }

    public function test_other_user_cannot_access_the_endpoint()
    {
        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser);

        $this->postJson('/api/v1/student-midwives/onboarding/about', [
            'about' => $this->about,
        ])
            ->assertForbidden();
    }

    public function test_validate_without_or_empty_about_should_error()
    {
        $this->actingAs($this->user);

        // Without about
        $this->postJson('/api/v1/student-midwives/onboarding/about')
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'about',
                ],
            ]);

        // Empty about
        $this->postJson('/api/v1/student-midwives/onboarding/about', [
            'about' => null,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'about',
                ],
            ]);
    }
}
