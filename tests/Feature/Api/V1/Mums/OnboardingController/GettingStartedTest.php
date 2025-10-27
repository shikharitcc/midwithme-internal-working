<?php

namespace Tests\Feature\Api\V1\Mums\OnboardingController;

use App\Actions\User\Mum\MumPregnancy\CalculateCurrentPregnancyWeek;
use App\Actions\User\Mum\MumPregnancy\CalculateDateConceived;
use App\Enums\PregnancyPeriodConstant;
use App\Services\HubSpotService;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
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

    public function testCanAddGettingStartedTest(): void
    {
        $user = User::factory()->mum()->create();

        $form_data = [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'preferred_name' => $this->faker->firstName(),
            'due_date' => $this->faker->date(),
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/getting-started', $form_data)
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

        $this->assertDatabaseHas('mums', [
            'id' => $user->accountable->id,
            'has_onboarding_personal_details' => true,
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
            ->postJson('/api/v1/mums/onboarding/getting-started', $form_data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['first_name', 'last_name', 'due_date']);
    }

    public function testIsPeriodCorrectAndDateConceived()
    {
        $user = User::factory()->mum()->create();

        $dueDate = Carbon::now()->addMonth(9);

        $formData = [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'preferred_name' => $this->faker->firstName(),
            'due_date' => $dueDate->format('Y-m-d'),
        ];

        $this->actingAs($user)
            ->postJson('/api/v1/mums/onboarding/getting-started', $formData)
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
                                'labor_due_date',
                                'current_pregnancy_week',
                                'average_pregnancy_weeks',
                                'date_conceived',
                            ],
                        ],
                    ],
                ]
            );

        $dueDate = Carbon::parse($dueDate, 'UTC');

        $currentPregnancyWeek = (new CalculateCurrentPregnancyWeek)->handle($dueDate);
        $dateConceived = (new CalculateDateConceived)->handle($dueDate);

        $this->actingAs($user)
            ->json('GET', '/api/v1/auth/me', [
                'include' => [
                    'accountable.currentMumPregnancy',
                ],
            ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'account' => [
                        'mum_pregnancy' => [
                            'current_pregnancy_week' => $currentPregnancyWeek,
                            'average_pregnancy_weeks' => PregnancyPeriodConstant::AVERAGE_PREGNANCY_PERIOD,
                            'date_conceived' => $dateConceived,
                        ],
                    ],
                ],
            ]);
    }
}
