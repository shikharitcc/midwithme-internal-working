<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Onboarding\HospitalsAndLocationController;

use App\Models\Hospital;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    private User $user;

    private string $placeId;

    private string $address;

    private string $latitude;

    private string $longitude;

    private Hospital $hospitalOne;

    private Hospital $hospitalTwo;

    private int $canTravelUpToRadius;

    private ?string $line1;

    private ?string $line2;

    private string $city;

    private string $state;

    private string $postal_code;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->studentMidwife()
            ->create();

        $this->placeId = 'ChIJs5ydyTiuEmsR0fRSlU0C7k0';
        $this->address = $this->faker->address();
        $this->latitude = $this->faker->latitude();
        $this->longitude = $this->faker->longitude();

        $this->line1 = 'Brisbane St';
        $this->line2 = null;
        $this->city = 'Perth';
        $this->state = 'WA';
        $this->postal_code = '6000';

        $this->hospitalOne = Hospital::find(1);
        $this->hospitalTwo = Hospital::find(2);

        $this->canTravelUpToRadius = 20000;
    }

    public function test_student_midwife_onboarding_can_set_hospitals_and_location()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertOk()
            ->assertJsonStructure(
                [
                    'data' => [
                        'id',
                        'full_name',
                        'first_name',
                        'last_name',
                        'email',
                        'account' => [
                            'has_hospital_restriction',
                            'can_travel_up_to_radius',
                            'location' => [
                                'address',
                                'place_id',
                                'latitude',
                                'longitude',
                                'line1',
                                'line2',
                                'city',
                                'state',
                                'postal_code',
                            ],
                            'student_midwife_hospitals' => [
                                [
                                    'id',
                                    'student_midwife_id',
                                    'hospital_id',
                                ],
                                [
                                    'id',
                                    'student_midwife_id',
                                    'hospital_id',
                                ],
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('locations', [
            'locationable_type' => $this->user->accountable->getMorphClass(),
            'locationable_id' => $this->user->accountable->id,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,

            'line1' => $this->line1,
            'line2' => $this->line2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
        ]);

        $this->assertDatabaseHas('student_midwives', [
            'id' => $this->user->accountable->id,
            'has_onboarding_hospital_and_location' => true,
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => null,
        ]);

        $this->assertDatabaseHas('student_midwife_hospitals', [
            'student_midwife_id' => $this->user->accountable->id,
            'hospital_id' => $this->hospitalOne->id,
        ]);

        $this->assertDatabaseHas('student_midwife_hospitals', [
            'student_midwife_id' => $this->user->accountable->id,
            'hospital_id' => $this->hospitalTwo->id,
        ]);
    }

    public function test_unauthorized_should_error()
    {
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertUnauthorized();
    }

    public function test_other_user_cannot_access_the_endpoint()
    {
        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser);

        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertForbidden();
    }

    public function test_without_hospital_ids_should_proceed()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'has_hospital_restriction' => false,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'full_name',
                    'first_name',
                    'last_name',
                    'email',
                    'account' => [
                        'location' => [
                            'address',
                            'place_id',
                            'latitude',
                            'longitude',

                            'line1',
                            'line2',
                            'city',
                            'state',
                            'postal_code',
                        ],
                        'student_midwife_hospitals' => [],
                    ],
                ],
            ]);

        $this->assertDatabaseHas('student_midwives', [
            'id' => $this->user->accountable->id,
            'has_onboarding_hospital_and_location' => true,
            'has_hospital_restriction' => false,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ]);
    }

    public function test_validate_without_or_empty_place_id_should_error()
    {
        $this->actingAs($this->user);

        // Without place_id
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.place_id',
                ],
            ]);

        // Empty place_id
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => null,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.place_id',
                ],
            ]);
    }

    public function test_validate_without_or_empty_address_should_error()
    {
        $this->actingAs($this->user);

        // Without address
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.address',
                ],
            ]);

        // Empty address
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => null,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.address',
                ],
            ]);
    }

    public function test_validate_without_or_empty_latitude_should_error()
    {
        $this->actingAs($this->user);

        // Without latitude
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.latitude',
                ],
            ]);

        // Empty latitude
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => null,
                'longitude' => $this->longitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.latitude',
                ],
            ]);
    }

    public function test_validate_without_or_empty_longitude_should_error()
    {
        $this->actingAs($this->user);

        // Without longitude
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => $this->latitude,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.longitude',
                ],
            ]);

        // Empty longitude
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => null,

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.longitude',
                ],
            ]);
    }

    public function test_validate_invalid_latitude_or_longitude_should_error()
    {
        $this->actingAs($this->user);

        // Without longitude
        $this->postJson('/api/v1/student-midwives/onboarding/hospitals-and-location', [
            'location' => [
                'place_id' => $this->placeId,
                'address' => $this->address,
                'latitude' => 'aaaa',
                'longitude' => 'aaaa',

                'line1' => $this->line1,
                'line2' => $this->line2,
                'city' => $this->city,
                'state' => $this->state,
                'postal_code' => $this->postal_code,
            ],
            'hospital_ids' => [
                $this->hospitalOne->id,
                $this->hospitalTwo->id,
            ],
            'has_hospital_restriction' => true,
            'can_travel_up_to_radius' => $this->canTravelUpToRadius,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'location.latitude',
                    'location.longitude',
                ],
            ]);
    }
}
