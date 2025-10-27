<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Chat\ChannelController;

use App\Models\Hospital;
use App\Models\Interest;
use App\Models\Mum;
use App\Models\StudentMidwife;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\Feature\Api\V1\Traits\WithFakeChatChannel;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;

class ShowTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFakeChatChannel;
    use WithFakeMumPairRequest;
    use WithFaker;

    private string $dueDate;

    private array $location;

    public function setUp(): void
    {
        parent::setUp();
        $this->dueDate = Carbon::now()->addMonth(4)->startOfDay()->toISOString();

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

    /**
     * @group chat
     * @group chat.channel.show
     * @group chat.student_midwife.channel.show
     */
    public function test_student_midwife_can_view_a_single_chat_with_matched_birth_hospital_and_matched_interests()
    {
        $mumUser = $this->createMumUser();

        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $hospital = Hospital::inRandomOrder()->first();

        $firstInterest = Interest::find(1);
        $secondInterest = Interest::find(2);

        $latitude = $this->location['latitude'];
        $longitude = $this->location['longitude'];

        /** @var Mum $mum */
        $mum = $mumUser->accountable;

        $mum->setDueDate($this->dueDate);
        $mum->setHospital($hospital->id);

        $mum->setLocation($latitude, $longitude, $this->location);

        $mumUser->setUserInterests([$firstInterest->id, $secondInterest->id]);

        $studentMidwifeUser->setUserInterests([$firstInterest->id]);

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $studentMidwifeUser->accountable;

        $studentMidwife->setStudentMidwifeHospitals([$hospital->id]);

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $this->getJson("/api/v1/student-midwives/chat/channels/{$channel->id}")
            ->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $channel->id,
                    'members' => [
                        [
                            'model' => [
                                'id' => $mumUser->id,
                                'primary_name' => $mumUser->primary_name,
                                'account' => [
                                    'mum_pregnancy' => [
                                        'id' => $mum->currentMumPregnancy->id,
                                        'labor_due_date' => $this->dueDate,
                                        'is_birth_hospital_matched' => true,
                                        'is_home_birth_affiliated_hospital_matched' => false,
                                        'birth_hospital' => [
                                            'id' => $hospital->id,
                                        ],
                                        'home_birth_affiliated_hospital' => null,
                                    ],
                                    'location' => [
                                        'address' => $this->location['address'],
                                        'place_id' => $this->location['place_id'],
                                        'latitude' => $latitude,
                                        'longitude' => $longitude,
                                    ],
                                ],
                                'user_interests' => [
                                    [
                                        'interest' => [
                                            'id' => $firstInterest->id,
                                        ],
                                        'is_interest_matched' => true,
                                    ],
                                    [
                                        'interest' => [
                                            'id' => $secondInterest->id,
                                        ],
                                        'is_interest_matched' => false,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'mum_pair_request' => [
                        'id' => $mumPairRequest->id,
                    ],
                ],
            ]);
    }

    /**
     * @group chat
     * @group chat.channel.show
     * @group chat.student_midwife.channel.show
     */
    public function test_student_midwife_can_view_a_single_chat_with_matched_affiliated_hospital_from_mum_and_matched_interests()
    {
        $mumUser = $this->createMumUser();

        $studentMidwifeUser = $this->createStudentMidwifeUser(actingAs: true);

        $hospital = Hospital::inRandomOrder()->first();

        $firstInterest = Interest::find(1);
        $secondInterest = Interest::find(2);

        /** @var Mum $mum */
        $mum = $mumUser->accountable;

        $mum->setDueDate($this->dueDate);

        $mum->setHospital(
            isHomeBirth: true,
            selectedHomeBirthAffiliatedHospitalId: $hospital->id
        );

        $mumUser->setUserInterests([$firstInterest->id, $secondInterest->id]);

        $studentMidwifeUser->setUserInterests([$firstInterest->id]);

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $studentMidwifeUser->accountable;

        $studentMidwife->setStudentMidwifeHospitals([$hospital->id]);

        $channel = $this->createChannel($mumUser, $studentMidwifeUser, hasDefaultMessage: true);
        $channel->acceptChatRequest();

        $mumPairRequest = $this->createMumPairRequest($mumUser, $studentMidwifeUser, $channel);

        $this->getJson("/api/v1/student-midwives/chat/channels/{$channel->id}")
            ->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $channel->id,
                    'members' => [
                        [
                            'model' => [
                                'id' => $mumUser->id,
                                'primary_name' => $mumUser->primary_name,
                                'account' => [
                                    'mum_pregnancy' => [
                                        'id' => $mum->currentMumPregnancy->id,
                                        'labor_due_date' => $this->dueDate,
                                        'is_birth_hospital_matched' => false,
                                        'is_home_birth_affiliated_hospital_matched' => true,
                                        'birth_hospital' => null,
                                        'home_birth_affiliated_hospital' => [
                                            'id' => $hospital->id,
                                        ],
                                    ],
                                    'location' => null,
                                ],
                                'user_interests' => [
                                    [
                                        'interest' => [
                                            'id' => $firstInterest->id,
                                        ],
                                        'is_interest_matched' => true,
                                    ],
                                    [
                                        'interest' => [
                                            'id' => $secondInterest->id,
                                        ],
                                        'is_interest_matched' => false,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'mum_pair_request' => [
                        'id' => $mumPairRequest->id,
                    ],
                ],
            ]);
    }
}
