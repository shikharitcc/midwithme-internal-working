<?php

namespace Api\V1\HelpCentreController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function testCanSubmitHelpCentre()
    {
        $user = User::factory()->mum()->create();

        $payload = [
            'subject' => $this->faker()->word,
            'description' => $this->faker()->words(20, true),
        ];

        $payload['attachments'] = [
            UploadedFile::fake()->image('imagetest.png'),
            UploadedFile::fake()->image('anotherimage.png'),
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/help-centre', $payload)
            ->assertSuccessful();

        $this->assertDatabaseHas('help_centres', Arr::except($payload, ['attachments']));
    }
}
