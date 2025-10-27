<?php

namespace Tests\Feature\Api\V1\Mums\ProfileController;

use App\Services\HubSpotService;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GettingStartedTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;
    /**
     * @var \App\Services\HubspotService|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $hubspot;


    protected function setUp(): void
    {
        parent::setUp();

        // This runs before each test
        $this->hubspot = $this->createMock(HubSpotService::class);
        config(['services.hubspot.access_key' => 'test_key']);
        config(['services.hubspot.enabled' => false]);

        // Bind the mock into Laravel’s container
        $this->app->instance(HubSpotService::class, $this->hubspot);
    }

    public function testCanUpdateGettingStartedTest(): void
    {
        $user = User::factory()->mum()->create();
        $form_data = [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'preferred_name' => $this->faker->firstName(),
            'due_date' => $this->faker->date(),
        ];

        $this->actingAs($user)
            ->putJson('/api/v1/mums/profile/getting-started', $form_data)
            ->assertOk()
            ->assertJsonStructure(
                [
                    'data' => [
                        'id',
                        'full_name',
                        'first_name',
                        'last_name',
                        'preferred_name',
                        'email',
                        'account' => [
                            'mum_pregnancy' => [
                                'id',
                                'mum_id',
                                'birth_hospital_id',
                            ],
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('users', [
            'first_name' => $form_data['first_name'],
            'last_name' => $form_data['last_name'],
            'preferred_name' => $form_data['preferred_name'],
        ]);

        $this->assertDatabaseHas('mum_pregnancies', [
            'mum_id' => $user->accountable->id,
            'labor_due_date' => $form_data['due_date'],
        ]);
    }

    public function testValidation(): void
    {
        $user = User::factory()->mum()->create();
        $form_data = [
            'first_name' => '',
            'last_name' => '',
            'due_date' => '',
        ];

        $this->actingAs($user)
            ->putJson('/api/v1/mums/profile/getting-started', $form_data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['first_name', 'last_name', 'due_date']);
    }
}
