<?php

namespace Tests\Feature\Api\V1\Mums\StudentMidwifeController;

use App\Contracts\Test\LocationBuilderInterface;
use App\Models\Hospital;
use App\Models\Interest;
use App\Support\Test\LocationBuilder;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    private Hospital $hospital;

    private Collection $interests;

    private LocationBuilderInterface $locationBuilder;

    public function setUp(): void
    {
        parent::setUp();

        $this->hospital = Hospital::whereNotNull('latitude')->whereNotNull('longitude')->inRandomOrder()->first();
        $this->interests = Interest::inRandomOrder()->take(2)->get();

        // Nearest
        $this->locationBuilder = (new LocationBuilder)
            ->setAddress('Spicy Vegetarian Food in Sydney, Australia')
            ->setPlaceId('ChIJs5ydyTiuEmsR0fRSlU0C7k0')
            ->setLatitude(-33.8670522)
            ->setLongitude(151.1957362)
            ->setLineOne('Brisbane St')
            ->setLineTwo(null)
            ->setCity('Perth')
            ->setState('WA')
            ->setPostalCode('6000');
    }

    /**
     * @group FindStudentMidwife
     *
     * -- prioritization --
     * 1. matched hospital
     * 2. student midwives' nearest home location distance to mum's hospital location
     * 3. matched interest
     */
    public function test_onboarded_mum_in_hospital_birth_get_student_midwives_order_by_prioritization()
    {
        $hospitalNearestToStudentMidwifeLocation = Hospital::find(2);

        $nearestLocationFromHospital = (new LocationBuilder)
            ->setAddress('Spicy Vegetarian Food in Sydney, Australia')
            ->setPlaceId('ChIJs5ydyTiuEmsR0fRSlU0C7k0')
            ->setLatitude(-33.8670522)
            ->setLongitude(151.1957362)
            ->setLineOne('Brisbane St')
            ->setLineTwo(null)
            ->setCity('Perth')
            ->setState('WA')
            ->setPostalCode('6000');

        $farthestLocationFromHospital = (new LocationBuilder)
            ->setAddress('Bennelong Point, Sydney NSW 2000, Australia')
            ->setPlaceId('ChIJ3S-JXmauEmsRUcIaWtf4MzE')
            ->setLatitude(-33.8567844)
            ->setLongitude(151.2152967)
            ->setLineOne('Bennelong Point')
            ->setLineTwo(null)
            ->setCity('Sydney')
            ->setState('NSW')
            ->setPostalCode('2000');

        $onboardedMumUser = User::factory()
            ->mum()
            ->withLocation($this->locationBuilder)
            ->withInterests($this->interests->pluck('id')->toArray())
            ->withMumDueDate($this->faker()->date())
            ->withMumHospital($hospitalNearestToStudentMidwifeLocation->id)
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithNearestLocationUser = User::factory()
            ->studentMidwife()
            ->withLocation($nearestLocationFromHospital)
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithFarthestLocationUser = User::factory()
            ->studentMidwife()
            ->withLocation($farthestLocationFromHospital)
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithHospitalAndInterestUser = User::factory()
            ->studentMidwife()
            ->withStudentMidwifeHospitals([$hospitalNearestToStudentMidwifeLocation->id])
            ->withInterests($this->interests->pluck('id')->toArray())
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithInterestUser = User::factory()
            ->studentMidwife()
            ->withInterests($this->interests->pluck('id')->toArray())
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithHospitalUser = User::factory()
            ->studentMidwife()
            ->withStudentMidwifeHospitals([$hospitalNearestToStudentMidwifeLocation->id])
            ->create([
                'onboarded_at' => now(),
            ]);

        $this->actingAs($onboardedMumUser);

        $this->getJson('/api/v1/mums/student-midwives?page=1')
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        [
                            'id' => $studentMidwifeWithHospitalAndInterestUser->id,
                            'email' => $studentMidwifeWithHospitalAndInterestUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithHospitalAndInterestUser->accountable_id,
                                'student_midwife_hospitals' => [
                                    [
                                        'hospital_id' => $onboardedMumUser->accountable->currentMumPregnancy->birth_hospital_id,
                                        'is_hospital_matched' => true,
                                    ],
                                ],
                            ],
                            'user_interests' => [
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(0)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(1)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                            ],
                        ],
                        [
                            'id' => $studentMidwifeWithHospitalUser->id,
                            'email' => $studentMidwifeWithHospitalUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithHospitalUser->accountable_id,
                                'student_midwife_hospitals' => [
                                    [
                                        'hospital_id' => $onboardedMumUser->accountable->currentMumPregnancy->birth_hospital_id,
                                        'is_hospital_matched' => true,
                                    ],
                                ],
                            ],
                        ],
                        [
                            'id' => $studentMidwifeWithNearestLocationUser->id,
                            'email' => $studentMidwifeWithNearestLocationUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithNearestLocationUser->accountable_id,
                            ],
                        ],
                        [
                            'id' => $studentMidwifeWithFarthestLocationUser->id,
                            'email' => $studentMidwifeWithFarthestLocationUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithFarthestLocationUser->accountable_id,
                            ],
                        ],
                    ],
                ]
            );

        $this->getJson('/api/v1/mums/student-midwives?page=2')
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        [
                            'id' => $studentMidwifeWithInterestUser->id,
                            'email' => $studentMidwifeWithInterestUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithInterestUser->accountable_id,
                            ],
                            'user_interests' => [
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(0)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(1)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseCount('student_midwives', 5);
    }

    /**
     * @group FindStudentMidwife
     *
     * -- prioritization --
     * 1. matched hospital
     * 2. student midwives' who are willing to travel with nearest home location distance to mum's home location
     * 3. matched interest
     */
    public function test_onboarded_mum_in_home_birth_get_student_midwives_order_by_prioritization()
    {
        $nearestLocationFromMumHome = (new LocationBuilder)
            ->setAddress('Spicy Vegetarian Food in Sydney, Australia')
            ->setPlaceId('ChIJs5ydyTiuEmsR0fRSlU0C7k0')
            ->setLatitude(-33.8670522)
            ->setLongitude(151.1957362)
            ->setLineOne('Brisbane St')
            ->setLineTwo(null)
            ->setCity('Perth')
            ->setState('WA')
            ->setPostalCode('6000');

        $farthestLocationFromMumHome = (new LocationBuilder)
            ->setAddress('Bennelong Point, Sydney NSW 2000, Australia')
            ->setPlaceId('ChIJ3S-JXmauEmsRUcIaWtf4MzE')
            ->setLatitude(-33.8567844)
            ->setLongitude(151.2152967)
            ->setLineOne('Bennelong Point')
            ->setLineTwo(null)
            ->setCity('Sydney')
            ->setState('NSW')
            ->setPostalCode('2000');

        $onboardedMumUser = User::factory()
            ->mum()
            ->withLocation($this->locationBuilder)
            ->withInterests($this->interests->pluck('id')->toArray())
            ->withMumDueDate($this->faker()->date())
            ->withMumHospital(
                isHomeBirth: true,
                homeBirthAffiliatedHospitalId: $this->hospital->id
            )
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithNearestHomeLocationUser = User::factory()
            ->studentMidwife()
            ->withLocation($nearestLocationFromMumHome)
            ->withStudentMidwifeTravelRadius(10000)
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithFarthestHomeLocationUser = User::factory()
            ->studentMidwife()
            ->withLocation($farthestLocationFromMumHome)
            ->withStudentMidwifeTravelRadius(10000)
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeWithHospitalAndInterestUser = User::factory()
            ->studentMidwife()
            ->withStudentMidwifeHospitals([$this->hospital->id])
            ->withInterests($this->interests->pluck('id')->toArray())
            ->create([
                'onboarded_at' => now(),
                'created_at' => now()->subDay(2),
            ]);

        $studentMidwifeWithInterestUser = User::factory()
            ->studentMidwife()
            ->withInterests($this->interests->pluck('id')->toArray())
            ->create([
                'onboarded_at' => now(),
                'created_at' => now()->subDay(1),
            ]);

        $studentMidwifeWithHospitalUser = User::factory()
            ->studentMidwife()
            ->withStudentMidwifeHospitals([$this->hospital->id])
            ->create([
                'onboarded_at' => now(),
            ]);

        $this->actingAs($onboardedMumUser);

        $this->getJson('/api/v1/mums/student-midwives?page=1')
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        [
                            'id' => $studentMidwifeWithNearestHomeLocationUser->id,
                            'email' => $studentMidwifeWithNearestHomeLocationUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithNearestHomeLocationUser->accountable_id,
                            ],
                        ],
                        [
                            'id' => $studentMidwifeWithFarthestHomeLocationUser->id,
                            'email' => $studentMidwifeWithFarthestHomeLocationUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithFarthestHomeLocationUser->accountable_id,
                            ],
                        ],
                        [
                            'id' => $studentMidwifeWithHospitalAndInterestUser->id,
                            'email' => $studentMidwifeWithHospitalAndInterestUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithHospitalAndInterestUser->accountable_id,
                                'student_midwife_hospitals' => [
                                    [
                                        'hospital_id' => $this->hospital->id,
                                        'is_hospital_matched' => true,
                                    ],
                                ],
                            ],
                            'user_interests' => [
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(0)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(1)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                            ],
                        ],
                        [
                            'id' => $studentMidwifeWithInterestUser->id,
                            'email' => $studentMidwifeWithInterestUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithInterestUser->accountable_id,
                            ],
                            'user_interests' => [
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(0)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                                [
                                    'interest_id' => $onboardedMumUser->userInterests->get(1)->interest_id,
                                    'is_interest_matched' => true,
                                ],
                            ],
                        ],
                    ],
                ]
            );

        $this->getJson('/api/v1/mums/student-midwives?page=2')
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        [
                            'id' => $studentMidwifeWithHospitalUser->id,
                            'email' => $studentMidwifeWithHospitalUser->email,
                            'account' => [
                                'id' => $studentMidwifeWithHospitalUser->accountable_id,
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseCount('student_midwives', 5);
    }

    /**
     * @group FindStudentMidwife
     */
    public function test_pre_onboarded_mum_get_student_midwives_order_by_oldest_onboarded_date()
    {
        $preOnboardedMumUser = User::factory()
            ->mum()
            ->create();

        $this->actingAs($preOnboardedMumUser);

        $studentMidwifeOne = User::factory()
            ->studentMidwife()
            ->create([
                'onboarded_at' => now(),
            ]);

        $studentMidwifeTwo = User::factory()
            ->studentMidwife()
            ->create([
                'onboarded_at' => now()->subDays(2),
            ]);

        $studentMidwifeThree = User::factory()
            ->studentMidwife()
            ->create([
                'onboarded_at' => now()->subDays(3),
            ]);

        $this->getJson('/api/v1/mums/student-midwives')
            ->assertOk()
            ->assertJson(
                [
                    'data' => [
                        [
                            'id' => $studentMidwifeThree->id,
                            'email' => $studentMidwifeThree->email,
                            'account' => [
                                'id' => $studentMidwifeThree->accountable_id,
                            ],
                        ],
                        [
                            'id' => $studentMidwifeTwo->id,
                            'email' => $studentMidwifeTwo->email,
                            'account' => [
                                'id' => $studentMidwifeTwo->accountable_id,
                            ],
                        ],
                        [
                            'id' => $studentMidwifeOne->id,
                            'email' => $studentMidwifeOne->email,
                            'account' => [
                                'id' => $studentMidwifeOne->accountable_id,
                            ],
                        ],
                    ],
                ]
            );
    }
}
