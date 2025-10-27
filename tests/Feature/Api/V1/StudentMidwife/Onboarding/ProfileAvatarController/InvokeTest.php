<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Onboarding\ProfileAvatarController;

use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_midwife_onboarding_can_upload_avatar()
    {
        $user = User::factory()
            ->studentMidwife()
            ->create();

        $this->actingAs($user);

        $this->postJson('/api/v1/student-midwives/onboarding/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('test.png'),
        ])
            ->assertCreated()
            ->assertJsonStructure(
                [
                    'data' => [
                        'id',
                        'name',
                        'file_name',
                        'collection_name',
                        'mime_type',
                        'size',
                        'created_at',
                        'url',
                        'thumb_url',
                        'responsive_url',
                    ],
                ]
            );

        $this->assertDatabaseHas('media', [
            'model_type' => (new User)->getMorphClass(),
            'model_id' => $user->getKey(),
            'collection_name' => MediaCollectionType::AVATAR,
            'mime_type' => 'image/png',
        ]);

        $this->assertDatabaseHas('student_midwives', [
            'id' => $user->accountable->id,
            'has_onboarding_avatar' => true,
        ]);
    }

    public function test_unauthenticated_user_cannot_upload_avatar()
    {
        $this->postJson('/api/v1/student-midwives/onboarding/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('test.png'),
        ])
            ->assertUnauthorized();
    }
}
