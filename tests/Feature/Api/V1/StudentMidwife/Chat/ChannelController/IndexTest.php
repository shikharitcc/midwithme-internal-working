<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Chat\ChannelController;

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

    public function test_student_midwife_can_view_list_of_chats()
    {
        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $mumUser = $this->createMumUser();
        $mumUser2 = $this->createMumUser();
        $mumUser3 = $this->createMumUser();

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $channel2 = $this->createChannel($mumUser2, $studentMidwifeUser, hasDefaultMessage: true);

        $channel3 = $this->createChannel($mumUser3, $studentMidwifeUser, hasDefaultMessage: true);

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $mumPairRequestForMumUser3 = $this->createMumPairRequest($mumUser3, $studentMidwifeUser, $channel3);
        $mumPairRequestForMumUser3->decline($studentMidwifeUser);

        $this->getJson('/api/v1/student-midwives/chat/channels')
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
            ])
            ->assertJsonCount(2, 'data');

    }

    public function test_student_midwife_can_view_list_of_pending_mum_pair_requests()
    {
        $mumUser = $this->createMumUser();
        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $this->json('GET', '/api/v1/student-midwives/chat/channels', [
            'filter' => [
                'tab' => 'requests',
            ],
        ])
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
                            'accepted_at' => null,
                            'formatted_status' => ChannelRequestStatus::PENDING,
                        ],
                    ],
                ],
                'meta' => [
                    'pending_mum_pair_requests_count' => 1,
                    'accepted_mum_pair_requests_count' => 0,
                ],
            ]);
    }

    public function test_student_midwife_can_view_list_of_accepted_mum_pair_requests()
    {
        $mumUser = $this->createMumUser();
        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);
        $mumPairRequest->accept($studentMidwifeUser);

        $this->json('GET', '/api/v1/student-midwives/chat/channels', [
            'filter' => [
                'tab' => 'paired',
            ],
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    [
                        'id' => $channel->id,
                        'mum_pair_request' => [
                            'id' => $mumPairRequest->id,
                            'declined_at' => null,
                            'unpaired_at' => null,
                            'formatted_status' => MumPairRequestStatus::ACCEPTED,
                        ],
                        'channel_request' => [
                            'formatted_status' => ChannelRequestStatus::ACCEPTED,
                        ],
                    ],
                ],
                'meta' => [
                    'pending_mum_pair_requests_count' => 0,
                    'accepted_mum_pair_requests_count' => 1,
                ],
            ]);
    }

    public function test_student_midwife_cannot_get_list_of_accepted_mum_pair_request_if_unpaired()
    {
        $mumUser = $this->createMumUser();
        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);
        $mumPairRequest->accept($studentMidwifeUser);

        $mumPairRequest->unpair($mumUser);

        $this->json('GET', '/api/v1/student-midwives/chat/channels', [
            'filter' => [
                'tab' => 'paired',
            ],
        ])
            ->assertOk()
            ->assertJson([
                'data' => [],
                'meta' => [
                    'pending_mum_pair_requests_count' => 0,
                    'accepted_mum_pair_requests_count' => 0,
                ],
            ])
            ->assertJsonCount(0, 'data');
    }
}
