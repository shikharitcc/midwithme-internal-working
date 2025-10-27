<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Onboarding\PersonalInformationController;

use App\Services\HubSpotService;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InvokeTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    private User $user;

    private string $firstName;

    private string $lastName;

    private string $preferredName;

    private string $university;
    /**
     * @var \App\Services\HubspotService|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $hubspot;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()
            ->studentMidwife()
            ->create();

        $this->firstName = $this->faker->firstName();
        $this->lastName = $this->faker->lastName();
        $this->preferredName = $this->faker->firstName();
        $this->university = 'University of Melbourne';

        
        // This runs before each test
        $this->hubspot = $this->createMock(HubSpotService::class);
        config(['services.hubspot.access_key' => 'test_key']);
        config(['services.hubspot.enabled' => false]);

        // Bind the mock into Laravel’s container
        $this->app->instance(HubSpotService::class, $this->hubspot);
    }

    public function test_onboarding_student_midwife_can_set_personal_information()
    {
        $this->actingAs($this->user);

        $this->postJson('/api/v1/student-midwives/onboarding/personal', [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'preferred_name' => $this->preferredName,
            'university' => $this->university,
        ])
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
                            'id',
                            'university',
                        ],
                    ],
                ]
            );

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'preferred_name' => $this->preferredName,
        ]);

        $this->assertDatabaseHas('student_midwives', [
            'id' => $this->user->accountable_id,
            'university' => $this->university,
            'has_onboarding_personal_details' => true,
        ]);
    }

    public function test_unauthenticated_user_cannot_proceed(): void
    {
        $this->json('POST', '/api/v1/student-midwives/onboarding/personal', [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'preferred_name' => $this->preferredName,
            'university' => $this->university,
        ])
            ->assertUnauthorized();
    }

    public function test_other_user_cannot_access_the_endpoint()
    {
        $mumUser = User::factory()->mum()->create();

        $this->actingAs($mumUser);

        $this->postJson('/api/v1/student-midwives/onboarding/personal', [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'preferred_name' => $this->preferredName,
            'university' => $this->university,
        ])
            ->assertForbidden();
    }

    public function test_validate_empty_first_name_should_error()
    {
        $this->actingAs($this->user);

        $this->json('POST', '/api/v1/student-midwives/onboarding/personal', [
            'first_name' => '',
            'last_name' => $this->lastName,
            'preferred_name' => $this->preferredName,
            'university' => $this->university,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'first_name',
                ],
            ]);
    }

    public function test_validate_empty_last_name_should_error()
    {
        $this->actingAs($this->user);

        $this->json('POST', '/api/v1/student-midwives/onboarding/personal', [
            'first_name' => $this->firstName,
            'last_name' => '',
            'preferred_name' => $this->preferredName,
            'university' => $this->university,
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'last_name',
                ],
            ]);
    }

    public function test_validate_empty_university_should_error()
    {
        $this->actingAs($this->user);

        $this->json('POST', '/api/v1/student-midwives/onboarding/personal', [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'university' => '',
        ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors' => [
                    'university',
                ],
            ]);
    }
}
