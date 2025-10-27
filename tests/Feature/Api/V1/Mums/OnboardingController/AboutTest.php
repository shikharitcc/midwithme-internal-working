<?php

namespace Tests\Feature\Api\V1\Mums\OnboardingController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AboutTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function testCanAddAboutTest(): void
    {
        $user = User::factory()->mum()->create();
        $form_data = [
            'about' => $this->faker->paragraph(5),
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/about', $form_data)
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'full_name',
                    'first_name',
                    'last_name',
                    'email',
                    'account' => [
                        'about',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('mums', [
            'about' => $form_data['about'],
            'has_onboarding_about' => true,
        ]);
    }

}
