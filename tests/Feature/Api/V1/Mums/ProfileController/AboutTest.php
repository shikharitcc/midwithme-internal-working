<?php

namespace Tests\Feature\Api\V1\Mums\ProfileController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AboutTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function testCanUpdateAboutTest(): void
    {
        $user = User::factory()->mum()->create();
        $form_data = [
            'about' => $this->faker->paragraph(5),
        ];

        $this->actingAs($user)
            ->putJson('/api/v1/mums/profile/about', $form_data)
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
        ]);
    }
}
