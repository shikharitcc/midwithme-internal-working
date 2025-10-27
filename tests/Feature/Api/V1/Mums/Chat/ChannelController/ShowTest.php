<?php

namespace Tests\Feature\Api\V1\Mums\Chat\ChannelController;

use App\Enums\ChannelRequestStatus;
use App\Enums\MumPairRequestStatus;
use App\Models\StudentMidwife;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeChatChannel;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class ShowTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeChatChannel;
    use WithFakeMumPairRequest;

    private array $location;

    public function setUp(): void
    {
        parent::setUp();

        $this->location = [
            'address' => 'Spicy Vegetarian Food in Sydney, Australia',
            'place_id' => 'ChIJs5ydyTiuEmsR0fRSlU0C7k0',
            'latitude' => -33.8670522,
            'longitude' => 151.1957362,

            'line1' => 'Brisbane St',
            'line2' => null,
            'city' => 'Perth',
            'state' => 'WA',
            'postal_code' => '6000',
        ];
    }

    public function test_mum_can_view_single_chat()
    {
        $mumUser = $this->createMumUser(actingAs: true);

        $studentMidwifeUser = $this->createStudentMidwifeUser();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $studentMidwifeUser->accountable;

        $latitude = $this->location['latitude'];
        $longitude = $this->location['longitude'];

        $studentMidwife->setLocation($latitude, $longitude, $this->location);

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $this->getJson("/api/v1/mums/chat/channels/{$channel->id}")
            ->assertOk()
            ->assertJson([
                'data' => [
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
                    'members' => [
                        [
                            'model' => [
                                'id' => $studentMidwifeUser->id,
                                'primary_name' => $studentMidwifeUser->primary_name,
                                'account' => [
                                    'location' => [
                                        'latitude' => $latitude,
                                        'longitude' => $longitude,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
    }
}
