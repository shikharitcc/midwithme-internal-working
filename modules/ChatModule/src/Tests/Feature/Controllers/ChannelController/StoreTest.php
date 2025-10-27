<?php

namespace Appetiser\Chat\Modules\Tests\Controllers\ChannelController;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Enums\ChannelType;
use Appetiser\Chat\Models\Channel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\V1\BaseTestCase;

class StoreTest extends BaseTestCase
{
    use RefreshDatabase;

    /**
     * @group chat
     * @group chat.channel.store
     */
    public function test_mum_can_create_channel()
    {
        $mumUser = $this->createMumUser(actingAs: true);
        $studentMidwifeUser = $this->createStudentMidwifeUser();

        $response = $this->postJson('/api/v1/chat/channels', [
            'user_id' => [
                $mumUser->id,
                $studentMidwifeUser->id,
            ],
            'type' => ChannelType::DIRECT,
        ])
            ->assertCreated();

        $channelId = $response->json('data.id');

        $channel = Channel::find($channelId);

        $this->assertDatabaseHas('chat_channels', [
            'id' => $channelId,
            'type' => ChannelType::DIRECT,
        ]);

        $this->assertDatabaseCount('chat_members', 2);

        $this->assertDatabaseHas('chat_members', [
            'channel_id' => $channelId,
            'model_type' => (new User)->getMorphClass(),
            'model_id' => $mumUser->id,
            'meta->is_initiator' => true,
        ]);

        $this->assertDatabaseHas('chat_members', [
            'channel_id' => $channelId,
            'model_type' => (new User)->getMorphClass(),
            'model_id' => $studentMidwifeUser->id,
            'meta' => null,
        ]);

        $this->assertDatabaseHas('chat_channel_request', [
            'channel_id' => $channelId,
        ]);

        $this->assertDatabaseCount('user_channels', 2);

        $this->assertDatabaseHas('user_channels', [
            'user_id' => $mumUser->id,
        ]);

        $this->assertDatabaseHas('user_channels', [
            'user_id' => $studentMidwifeUser->id,
        ]);

        $this->assertNotEmpty($channel->channel_id);
        $this->assertNotEmpty($mumUser->userChannel->channel_name_id);
        $this->assertNotEmpty($studentMidwifeUser->userChannel->channel_name_id);
    }

    /**
     * @group chat
     * @group chat.channel.store
     */
    public function test_student_midwife_cannot_create_channel()
    {
        $mumUser = $this->createMumUser();
        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $this->postJson('/api/v1/chat/channels', [
            'user_id' => [
                $mumUser->id,
                $studentMidwifeUser->id,
            ],
            'type' => ChannelType::DIRECT,
        ])
            ->assertForbidden()
            ->assertJson([
                'message' => 'You are not allowed to create a channel.',
            ]);
    }
}
