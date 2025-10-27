<?php

namespace Tests\Feature\Api\V1\Mums\OnboardingController;

use App\Models\Interest;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InterestsTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function testCanAddInterestsTest(): void
    {
        $user = User::factory()->mum()->create();

        $interest = Interest::find(1);
        $anotherInterest = Interest::find(2);

        $formData = [
            'interest_ids' => [
                $interest->id,
                $anotherInterest->id,
            ],
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/interests', $formData)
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
            'user_id' => $user->id,
            'interest_id' => $interest->id,
        ]);

        $this->assertDatabaseHas('user_interests', [
            'user_id' => $user->id,
            'interest_id' => $anotherInterest->id,
        ]);

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_interests' => true,
        ]);
    }

}
