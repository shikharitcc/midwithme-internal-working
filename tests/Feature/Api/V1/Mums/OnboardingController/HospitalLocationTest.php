<?php

namespace Tests\Feature\Api\V1\Mums\OnboardingController;

use App\Enums\DontKnowYetOption;
use App\Models\Hospital;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HospitalLocationTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_mum_can_set_birth_hospital_and_home_location(): void
    {
        $user = User::factory()->mum()->create();

        $hospital = Hospital::inRandomOrder()->first();

        $address = $this->faker->address();
        $latitude = $this->faker->latitude();
        $longitude = $this->faker->longitude();

        $formData = [
            'birth_hospital_id' => $hospital->id,
            'location' => [
                'place_id' => 'ChIJs5ydyTiuEmsR0fRSlU0C7k0',
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,

                'line1' => 'Brisbane St',
                'line2' => null,
                'city' => 'Perth',
                'state' => 'WA',
                'postal_code' => '6000',
            ],
            'is_home_birth' => false,
            'home_birth_affiliated_hospital_id' => null,
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/hospital-location', $formData)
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
                            'mum_pregnancy' => [
                                'id',
                                'mum_id',
                                'birth_hospital_id',
                                'is_home_birth',
                                'home_birth_affiliated_hospital_id',
                                'dont_know_home_birth_affiliated_hospital',
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('locations', [
            'locationable_type' => $user->accountable->getMorphClass(),
            'locationable_id' => $user->accountable->id,
            'address' => $address,
            'latitude' => $latitude,
            'longitude' => $longitude,

            'line1' => 'Brisbane St',
            'line2' => null,
            'city' => 'Perth',
            'state' => 'WA',
            'postal_code' => '6000',
        ]);

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_hospital_and_location' => true,
        ]);

        $this->assertDatabaseHas('mum_pregnancies', [
            'mum_id' => $user->accountable->id,
            'birth_hospital_id' => $hospital->id,
            'dont_know_birth_hospital' => false,
            'is_home_birth' => false,
            'home_birth_affiliated_hospital_id' => null,
            'dont_know_home_birth_affiliated_hospital' => false,
        ]);
    }

    public function test_mum_can_set_home_birth_affiliated_hospital_and_home_location(): void
    {
        $user = User::factory()->mum()->create();

        $hospital = Hospital::inRandomOrder()->first();

        $address = $this->faker->address();
        $latitude = $this->faker->latitude();
        $longitude = $this->faker->longitude();

        $formData = [
            'birth_hospital_id' => null,
            'location' => [
                'place_id' => 'ChIJs5ydyTiuEmsR0fRSlU0C7k0',
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,

                'line1' => 'Brisbane St',
                'line2' => null,
                'city' => 'Perth',
                'state' => 'WA',
                'postal_code' => '6000',
            ],
            'is_home_birth' => true,
            'home_birth_affiliated_hospital_id' => $hospital->id,
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/hospital-location', $formData)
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
                            'mum_pregnancy' => [
                                'id',
                                'mum_id',
                                'birth_hospital_id',
                                'dont_know_birth_hospital',
                                'home_birth_affiliated_hospital_id',
                                'is_home_birth',
                                'dont_know_home_birth_affiliated_hospital',
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('locations', [
            'locationable_type' => $user->accountable->getMorphClass(),
            'locationable_id' => $user->accountable->id,
            'address' => $address,
            'latitude' => $latitude,
            'longitude' => $longitude,

            'line1' => 'Brisbane St',
            'line2' => null,
            'city' => 'Perth',
            'state' => 'WA',
            'postal_code' => '6000',
        ]);

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_hospital_and_location' => true,
        ]);

        $this->assertDatabaseHas('mum_pregnancies', [
            'mum_id' => $user->accountable->id,
            'birth_hospital_id' => null,
            'dont_know_birth_hospital' => false,
            'is_home_birth' => true,
            'home_birth_affiliated_hospital_id' => $hospital->id,
            'dont_know_home_birth_affiliated_hospital' => false,
        ]);
    }

    public function test_mum_dont_know_yet_home_birth_affiliated_hospital(): void
    {
        $user = User::factory()->mum()->create();

        $hospital = Hospital::inRandomOrder()->first();

        $address = $this->faker->address();
        $latitude = $this->faker->latitude();
        $longitude = $this->faker->longitude();

        $formData = [
            'birth_hospital_id' => null,
            'location' => [
                'place_id' => 'ChIJs5ydyTiuEmsR0fRSlU0C7k0',
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,

                'line1' => 'Brisbane St',
                'line2' => null,
                'city' => 'Perth',
                'state' => 'WA',
                'postal_code' => '6000',
            ],
            'is_home_birth' => true,
            'home_birth_affiliated_hospital_id' => DontKnowYetOption::ID,
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/hospital-location', $formData)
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
                            'mum_pregnancy' => [
                                'id',
                                'mum_id',
                                'birth_hospital_id',
                                'home_birth_affiliated_hospital_id',
                                'is_home_birth',
                                'dont_know_home_birth_affiliated_hospital',
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('locations', [
            'locationable_type' => $user->accountable->getMorphClass(),
            'locationable_id' => $user->accountable->id,
            'address' => $address,
            'latitude' => $latitude,
            'longitude' => $longitude,

            'line1' => 'Brisbane St',
            'line2' => null,
            'city' => 'Perth',
            'state' => 'WA',
            'postal_code' => '6000',
        ]);

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_hospital_and_location' => true,
        ]);

        $this->assertDatabaseHas('mum_pregnancies', [
            'mum_id' => $user->accountable->id,
            'birth_hospital_id' => null,
            'dont_know_birth_hospital' => false,
            'is_home_birth' => true,
            'home_birth_affiliated_hospital_id' => null,
            'dont_know_home_birth_affiliated_hospital' => true,
        ]);
    }

    public function test_mum_dont_know_yet_birth_hospital(): void
    {
        $user = User::factory()->mum()->create();

        $address = $this->faker->address();
        $latitude = $this->faker->latitude();
        $longitude = $this->faker->longitude();

        $formData = [
            'birth_hospital_id' => DontKnowYetOption::ID,
            'location' => [
                'place_id' => 'ChIJs5ydyTiuEmsR0fRSlU0C7k0',
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,

                'line1' => 'Brisbane St',
                'line2' => null,
                'city' => 'Perth',
                'state' => 'WA',
                'postal_code' => '6000',
            ],
            'is_home_birth' => false,
            'home_birth_affiliated_hospital_id' => null,
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/hospital-location', $formData)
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
                            'mum_pregnancy' => [
                                'id',
                                'mum_id',
                                'birth_hospital_id',
                                'dont_know_birth_hospital',
                                'home_birth_affiliated_hospital_id',
                                'is_home_birth',
                                'dont_know_home_birth_affiliated_hospital',
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('locations', [
            'locationable_type' => $user->accountable->getMorphClass(),
            'locationable_id' => $user->accountable->id,
            'address' => $address,
            'latitude' => $latitude,
            'longitude' => $longitude,

            'line1' => 'Brisbane St',
            'line2' => null,
            'city' => 'Perth',
            'state' => 'WA',
            'postal_code' => '6000',
        ]);

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_hospital_and_location' => true,
        ]);

        $this->assertDatabaseHas('mum_pregnancies', [
            'mum_id' => $user->accountable->id,
            'birth_hospital_id' => null,
            'dont_know_birth_hospital' => true,
            'is_home_birth' => false,
            'home_birth_affiliated_hospital_id' => null,
            'dont_know_home_birth_affiliated_hospital' => false,
        ]);
    }

    public function testValidation(): void
    {
        $user = User::factory()->mum()->create();

        $hospital = Hospital::inRandomOrder()->first();

        $this->actingAs($user);

        $placeId = 'ChIJs5ydyTiuEmsR0fRSlU0C7k0';
        $address = $this->faker->address();
        $latitude = $this->faker->latitude();
        $longitude = $this->faker->longitude();

        // incorrect birth_hospital_id
        $this->json('POST', '/api/v1/mums/onboarding/hospital-location', [
            'birth_hospital_id' => '23424',
            'location' => [
                'place_id' => $placeId,
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['birth_hospital_id'],
            ]);

        // empty place_id
        $this->json('POST', '/api/v1/mums/onboarding/hospital-location', [
            'birth_hospital_id' => $hospital->id,
            'location' => [
                'place_id' => '',
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['location.place_id'],
            ]);

        // empty address
        $this->json('POST', '/api/v1/mums/onboarding/hospital-location', [
            'birth_hospital_id' => $hospital->id,
            'location' => [
                'place_id' => $placeId,
                'address' => '',
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['location.address'],
            ]);

        // empty latitude
        $this->json('POST', '/api/v1/mums/onboarding/hospital-location', [
            'birth_hospital_id' => $hospital->id,
            'location' => [
                'place_id' => $placeId,
                'address' => $address,
                'latitude' => '',
                'longitude' => $longitude,
            ],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['location.latitude'],
            ]);

        // empty longitude
        $this->json('POST', '/api/v1/mums/onboarding/hospital-location', [
            'birth_hospital_id' => $hospital->id,
            'location' => [
                'place_id' => $placeId,
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => '',
            ],
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['location.longitude'],
            ]);

        // incorrect home_birth_affiliated_hospital_id
        $this->json('POST', '/api/v1/mums/onboarding/hospital-location', [
            'birth_hospital_id' => $hospital->id,
            'location' => [
                'place_id' => $placeId,
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'is_home_birth' => true,
            'home_birth_affiliated_hospital_id' => 'aaaa',
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => ['home_birth_affiliated_hospital_id'],
            ]);
    }
}
