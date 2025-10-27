<?php

namespace Api\V1\Mums\Chat\ChannelController;

use App\Enums\ChatStatusEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeChatChannel;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class RecentTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeChatChannel;
    use WithFakeMumPairRequest;

    public function test_mum_can_view_recent_list_of_chats()
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = $this->createStudentMidwifeUser();
        $studentMidwifeUser2 = $this->createStudentMidwifeUser();
        $studentMidwifeUser3 = $this->createStudentMidwifeUser();

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $channel2 = $this->createChannel($mumUser, $studentMidwifeUser2, hasDefaultMessage: true);

        $channel3 = $this->createChannel($mumUser, $studentMidwifeUser3, mumSendMessage: true);

        $channel->update([
            'last_activity_at' => now()->addMinutes(2),
        ]);

        $channel2->update([
            'last_activity_at' => now()->addMinutes(1),
        ]);

        $channel3->update([
            'last_activity_at' => now()->addMinutes(3),
        ]);

        $this->getJson('/api/v1/mums/chat/channels/recent')
            ->assertOk()
            ->assertJson([
                'data' => [
                    [
                        'id' => $channel3->id,
                        'chat_status' => ChatStatusEnum::NEW_MESSAGE,
                    ],
                    [
                        'id' => $channel->id,
                        'chat_status' => ChatStatusEnum::YOU_SENT_PAIR_REQUEST,
                    ],
                    [
                        'id' => $channel2->id,
                        'chat_status' => ChatStatusEnum::AWAITING_REPLY,
                    ],

                ],
            ]);
    }
}
