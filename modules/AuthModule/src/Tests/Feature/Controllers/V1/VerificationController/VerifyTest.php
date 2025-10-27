<?php

namespace Appetiser\Auth\Tests\Feature\Controllers\V1\VerificationController;

use App\Enums\UserType;
use App\Models\VerificationCodeBypasser;
use App\Services\HubSpotService;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VerifyTest extends TestCase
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
        $this->app->instance(HubspotService::class, $this->hubspot);
    }

    private function authenticateEmailUser(): array
    {
        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $em = $this->faker->email,
            'password' => 'Password123#',
            'password_confirmation' => 'Password123#',
            'role' => UserType::STUDENT_MIDWIFE,
        ]);

        $user = User::where('email', $em)->firstOrFail();

        $user = Sanctum::actingAs($user, ['*']);
        $token = $user->createToken(config('app.name'))->plainTextToken;

        return [$user, $token];
    }

    private function authenticatePhoneUser(): array
    {
        $phoneNumber = '61'.$this->faker->numerify('4########');

        $this->json('POST', '/api/v1/auth/register', [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'phone_number' => $ph = $phoneNumber,
            'otp' => '00000',
            'role' => UserType::STUDENT_MIDWIFE,
        ]);

        $user = User::where('phone_number', $ph)->firstOrFail();

        $user = Sanctum::actingAs($user, ['*']);
        $token = $user->createToken(config('app.name'))->plainTextToken;

        return [$user, $token];
    }

    /**
     * @group AuthModule
     */
    public function testUnverifiedUserCanVerifyEmail(): void
    {
        [$user, $token] = $this->authenticateEmailUser();

        $this->json(
            'POST',
            '/api/v1/auth/verification/verify',
            ['via' => 'email', 'token' => $user->email_verification_code],
            ['Authorization' => "Bearer $token"]
        )->assertOk();

        tap($user->fresh(), function ($user) {
            $this->assertNotNull($user->email_verified_at);
        });
    }

    /**
     * @group AuthModule
     */
    public function testUnverifiedUserCanVerifyPhoneNumber(): void
    {
        [$user, $token] = $this->authenticatePhoneUser();

        $this->json(
            'POST',
            '/api/v1/auth/verification/verify',
            ['via' => 'phone_number', 'token' => $user->phone_number_verification_code],
            ['Authorization' => "Bearer $token"]
        )->assertOk();

        tap($user->fresh(), function ($user) {
            $this->assertNotNull($user->phone_number_verified_at);
        });
    }

    /**
     * @group AuthModule
     */
    public function testTokenShouldBeValidated(): void
    {
        [$user, $token] = $this->authenticateEmailUser();

        // token is required
        $this->json('POST', '/api/v1/auth/verification/verify', [
            'token' => '',
            'via' => 'email',
        ], ['Authorization' => "Bearer $token"])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['token']]);

        // token must be equal to user email_verification_token
        $this->json('POST', '/api/v1/auth/verification/verify', [
            'token' => Str::random(5), // some random token
            'via' => 'email',
        ], ['Authorization' => "Bearer $token"])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['token']]);
    }

    /**
     * @group AuthModule
     */
    public function testViaShouldBeValidated(): void
    {
        [$user, $token] = $this->authenticateEmailUser();

        // via is required
        $this->json('POST', '/api/v1/auth/verification/verify', [
            'token' => $user->email_verification_code,
            'via' => '',
        ], ['Authorization' => "Bearer $token"])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['via']]);

        $this->json('POST', '/api/v1/auth/verification/verify', [
            'token' => Str::random(5),
            'via' => 'facebook', // via not exist
        ], ['Authorization' => "Bearer $token"])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['via']]);
    }

    /**
     * @group AuthModule
     */
    public function testBypasserEmailCanBypassVerificationCode(): void
    {
        config(['appetiser.auth.use_bypass_code' => false]);

        [$user, $token] = $this->authenticateEmailUser();

        VerificationCodeBypasser::updateOrCreate([
            'email' => $user->email,
        ]);

        $this->json('POST', '/api/v1/auth/verification/verify', [
            'token' => '00000',
            'via' => 'email',
        ], ['Authorization' => "Bearer $token"])
            ->assertOk();

        config(['appetiser.auth.use_bypass_code' => true]);
    }

    /**
     * @group AuthModule
     */
    public function testNotSetAsBypasserEmailCannotBypassVerificationCode(): void
    {
        config(['appetiser.auth.use_bypass_code' => false]);

        [$user, $token] = $this->authenticateEmailUser();

        $this->json('POST', '/api/v1/auth/verification/verify', [
            'token' => '00000',
            'via' => 'email',
        ], ['Authorization' => "Bearer $token"])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['token']]);

        config(['appetiser.auth.use_bypass_code' => true]);
    }
}
