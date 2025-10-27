<?php

namespace Tests\Feature\Api\V1\Mums\OnboardingController;

use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AvatarTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function testCanAddAvatarTest(): void
    {
        $user = User::factory()->mum()->create();
        $form_data = [
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/avatar', $form_data)
            ->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'file_name',
                    'collection_name',
                    'url',
                ],
            ]);

        $this->assertDatabaseHas('media', [
            'model_type' => $user->getMorphClass(),
            'model_id' => $user->id,
            'collection_name' => MediaCollectionType::AVATAR,
        ]);

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_avatar' => true,
        ]);
    }

    public function testValidation(): void
    {
        $user = User::factory()->mum()->create();
        $form_data = [
            'avatar' => null,
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/avatar', $form_data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['avatar']);
    }
}
