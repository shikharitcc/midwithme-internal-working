<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Onboarding\InterestController;

use App\Models\Interest;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Interest $interestOne;

    private Interest $interestTwo;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->studentMidwife()
            ->create();

        $this->interestOne = Interest::find(1);
        $this->interestTwo = Interest::find(2);
    }

    public function test_student_midwife_onboarding_can_set_interests()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/interests', [
            'interest_ids' => [
                $this->interestOne->id,
                $this->interestTwo->id,
            ],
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
                        'user_interests' => [
                            [
                                'id',
                                'user_id',
                                'interest_id',
                            ],
                            [
                                'id',
                                'user_id',
                                'interest_id',
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('user_interests', [
            'user_id' => $this->user->id,
            'interest_id' => $this->interestOne->id,
        ]);

        $this->assertDatabaseHas('user_interests', [
            'user_id' => $this->user->id,
            'interest_id' => $this->interestTwo->id,
        ]);

        $this->assertDatabaseHas('student_midwives', [
            'id' => $this->user->accountable->id,
            'has_onboarding_interests' => true,
        ]);
    }

    public function test_unauthorized_should_error()
    {
        $this->postJson('/api/v1/student-midwives/onboarding/interests', [
            'interest_ids' => [
                $this->interestOne->id,
                $this->interestTwo->id,
            ],
        ])
            ->assertUnauthorized();
    }

    public function test_other_user_cannot_access_the_endpoint()
    {
        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser);

        $this->postJson('/api/v1/student-midwives/onboarding/interests', [
            'interest_ids' => [
                $this->interestOne->id,
                $this->interestTwo->id,
            ],
        ])
            ->assertForbidden();
    }

    public function test_validate_empty_interest_id_should_error()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/interests')
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'interest_ids',
                ],
            ]);

        $this->postJson('/api/v1/student-midwives/onboarding/interests', [
            'interest_ids' => [],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'interest_ids',
                ],
            ]);
    }

    public function test_validate_invalid_interest_id_should_error()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/interests', [
            'interest_ids' => [
                000,
            ],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'interest_ids.0',
                ],
            ]);
    }
}
