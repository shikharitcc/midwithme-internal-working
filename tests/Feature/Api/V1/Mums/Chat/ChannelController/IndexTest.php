<?php

namespace Tests\Feature\Api\V1\Mums\Chat\ChannelController;

use App\Enums\ChannelRequestStatus;
use App\Enums\MumPairRequestStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeChatChannel;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class IndexTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeChatChannel;
    use WithFakeMumPairRequest;

    public function test_mum_can_view_all_list_of_chats()
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = $this->createStudentMidwifeUser();
        $studentMidwifeUser2 = $this->createStudentMidwifeUser();

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $channel2 = $this->createChannel($mumUser, $studentMidwifeUser2, hasDefaultMessage: true);

        $channel->update([
            'last_activity_at' => now()->addMinutes(2),
        ]);

        $channel2->update([
            'last_activity_at' => now()->addMinutes(1),
        ]);

        $this->getJson('/api/v1/mums/chat/channels')
            ->assertOk()
            ->assertJson([
                'data' => [
                    [
                        'id' => $channel->id,
                        'mum_pair_request' => [
                            'id' => $mumPairRequest->id,
                            'accepted_at' => null,
                            'declined_at' => null,
                            'unpaired_at' => null,
                            'formatted_status' => MumPairRequestStatus::PENDING,
                        ],
                        'channel_request' => [
                            'formatted_status' => ChannelRequestStatus::ACCEPTED,
                        ],
                    ],
                    [
                        'id' => $channel2->id,
                        'mum_pair_request' => null,
                        'channel_request' => [
                            'accepted_at' => null,
                            'formatted_status' => ChannelRequestStatus::PENDING,
                        ],
                    ],
                ],
            ]);
    }
}
