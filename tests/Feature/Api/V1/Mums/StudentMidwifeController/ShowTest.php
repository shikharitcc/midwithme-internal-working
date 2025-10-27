<?php

namespace Tests\Feature\Api\V1\Mums\StudentMidwifeController;

use App\Enums\ChatChannelStatusType;
use App\Models\Hospital;
use App\Models\Interest;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\Feature\Api\V1\Traits\WithFakeChatChannel;
use Tests\Feature\Api\V1\Traits\WithFakeMumPairRequest;
use Tests\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase;
    use WithFakeChatChannel;
    use WithFakeMumPairRequest;
    use WithFaker;

    private Hospital $hospital;

    private Collection $interests;

    private array $location;

    public function setUp(): void
    {
        parent::setUp();

        $this->hospital = Hospital::inRandomOrder()->first();
        $this->interests = Interest::inRandomOrder()->take(2)->get();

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
     * @group student-midwife
     * @group student-midwife.mums.show
     */
    public function test_mum_can_get_show_student_midwife_with_chat_history_and_pair_request()
    {
        $onboardedMumUser = $this->setupOnboardedMumUser();

        $studentMidwifeUser = $this->setupStudentMidwifeUser();

        $this->actingAs($onboardedMumUser);

        /** @var Channel $channel */
        $channel = $this->createChannel($onboardedMumUser, $studentMidwifeUser);
        $channel->sendMessage($onboardedMumUser, 'test message');

        $mumPairRequest = $this->createMumPairRequest($onboardedMumUser, $studentMidwifeUser, $channel);

        $this->getJson("/api/v1/mums/student-midwives/{$studentMidwifeUser->id}")
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        'id' => $studentMidwifeUser->id,
                        'email' => $studentMidwifeUser->email,
                        'account' => [
                            'id' => $studentMidwifeUser->accountable_id,
                            'student_midwife_hospitals' => [
                                [
                                    'hospital_id' => $onboardedMumUser->accountable->currentMumPregnancy->birth_hospital_id,
                                    'is_hospital_matched' => true,
                                ],
                            ],
                        ],
                        'user_interests' => [
                            [
                                'interest_id' => $onboardedMumUser->userInterests->first()->interest_id,
                                'is_interest_matched' => true,
                            ],
                            [
                                'is_interest_matched' => false,
                            ],
                        ],
                    ],
                    'meta' => [
                        'has_chat_exists' => true,
                        'channel' => [
                            'id' => $channel->id,
                            'mum_pair_request' => [
                                'id' => $mumPairRequest->id,
                                'mum_id' => $onboardedMumUser->accountable_id,
                                'student_midwife_id' => $studentMidwifeUser->accountable_id,
                            ],
                            'channel_status' => [
                                'id' => $channel->currentChannelStatus->id,
                                'status' => ChatChannelStatusType::ACTIVE,
                            ],
                        ],
                    ],
                ]
            );
    }

    /**
     * @group student-midwife
     * @group student-midwife.mums.show
     */
    public function test_mum_can_get_show_student_midwife_without_chat_history()
    {
        $onboardedMumUser = $this->setupOnboardedMumUser();

        $studentMidwifeUser = $this->setupStudentMidwifeUser();

        $this->actingAs($onboardedMumUser);

        $this->getJson("/api/v1/mums/student-midwives/{$studentMidwifeUser->id}")
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        'id' => $studentMidwifeUser->id,
                        'email' => $studentMidwifeUser->email,
                        'account' => [
                            'id' => $studentMidwifeUser->accountable_id,
                            'student_midwife_hospitals' => [
                                [
                                    'hospital_id' => $onboardedMumUser->accountable->currentMumPregnancy->birth_hospital_id,
                                    'is_hospital_matched' => true,
                                ],
                            ],
                        ],
                        'user_interests' => [
                            [
                                'interest_id' => $onboardedMumUser->userInterests->first()->interest_id,
                                'is_interest_matched' => true,
                            ],
                            [
                                'is_interest_matched' => false,
                            ],
                        ],
                    ],
                    'meta' => [
                        'has_chat_exists' => false,
                        'channel' => null,
                    ],
                ]
            );
    }

    /**
     * @group student-midwife
     * @group student-midwife.mums.show
     */
    public function test_cannot_get_show_non_student_midwife_user()
    {
        $anotherMumUser = User::factory()->mum()->create();

        $onboardedMumUser = $this->setupOnboardedMumUser();

        $this->actingAs($onboardedMumUser);

        $this->getJson("/api/v1/mums/student-midwives/{$anotherMumUser->id}")
            ->assertUnauthorized()
            ->assertJson([
                'message' => 'User is not student midwife.',
            ]);
    }

    private function setupOnboardedMumUser()
    {
        $user = User::factory()
            ->mum()
            ->create([
                'onboarded_at' => now(),
            ]);

        $latitude = $this->location['latitude'];
        $longitude = $this->location['longitude'];

        $interestIds = [$this->interests->first()->id];

        $user->accountable->setLocation($latitude, $longitude, $this->location);

        $user->accountable->setDueDate($this->faker()->date());
        $user->accountable->setHospital($this->hospital->id);

        $user->setUserInterests($interestIds);

        return $user;
    }

    private function setupStudentMidwifeUser()
    {
        $user = User::factory()->studentMidwife()->create([
            'onboarded_at' => now(),
        ]);

        $hospitalIds = [$this->hospital->id];

        $user->accountable->setStudentMidwifeHospitals($hospitalIds);

        $user->setUserInterests($this->interests->pluck('id')->toArray());

        return $user;
    }
}
