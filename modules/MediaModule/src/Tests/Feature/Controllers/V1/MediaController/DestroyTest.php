<?php

namespace Appetiser\Media\Tests\Feature\Controllers\V1\MediaController;

use Appetiser\Auth\Models\User;
use Appetiser\Media\Models\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestroyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @group MediaModule
     */
    public function testDeleteMedia(): void
    {
        $user = User::factory()
            ->create();

        $media = Media::factory()
            ->create(
                [
                    'model_type' => User::class,
                    'model_id' => $user->getKey(),
                ]
            );

        $this->actingAs($user);
        $this->deleteJson("/api/v1/media/{$media->getKey()}")
            ->assertOk();

        $this->assertModelMissing($media);
    }
}
