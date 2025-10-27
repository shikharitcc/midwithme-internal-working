<?php

namespace Appetiser\Auth\Tests\Feature\Controllers\V1\AuthController;

use Appetiser\Auth\Enums\ErrorCodes;
use Appetiser\Auth\Enums\UsernameType;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @group AuthModule
     */
    public function testRegisteredUserCanLoginViaEmail(): void
    {
        $user = Sanctum::actingAs(
            User::factory()->create(['email_verified_at' => now()]),
            ['*']
        );

        $response = $this->json('POST', '/api/v1/auth/login', [
            'username' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['access_token', 'token_type', 'expires_in'],
            ]);

        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($user);
    }

    /**
     * @group AuthModule
     */
    public function testRegisteredUserCanLoginViaPhoneNumber(): void
    {
        $user = Sanctum::actingAs(
            User::factory()->create([
                'primary_username' => UsernameType::PHONE_NUMBER,
                'phone_number_verified_at' => now(),
            ]),
            ['*']
        );

        $response = $this->json('POST', '/api/v1/auth/login', [
            'username' => $user->phone_number,
            'password' => 'password',
            'otp' => '00000',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['access_token', 'token_type', 'expires_in'],
            ]);

        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($user);
    }

    /**
     * @disabled
     *
     * @group AuthModule
     */
    public function unverifiedUserEmailCannotLogIn(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $this->json('POST', '/api/v1/auth/login', [
            'username' => $user->email,
            'password' => 'password',
        ])->assertStatus(401)
            ->assertJson([
                'error_code' => ErrorCodes::UNVERIFIED_EMAIL,
            ]);
    }

    /**
     * @disabled
     *
     * @group AuthModule
     */
    public function unverifiedUserPhoneNumberCannotLogIn(): void
    {
        $user = User::factory()->create([
            'phone_number_verified_at' => null,
        ]);

        $this->json('POST', '/api/v1/auth/login', [
            'username' => $user->phone_number,
            'password' => 'password',
        ])->assertStatus(401)
            ->assertJson([
                'error_code' => ErrorCodes::UNVERIFIED_PHONE_NUMBER,
            ]);
    }

    /**
     * @group AuthModule
     */
    public function testUnregisteredUsersCannotLogIn(): void
    {
        $this->json('POST', '/api/v1/auth/login', [
            'username' => 'some.random@email.com',
            'password' => 'password',
        ])->assertStatus(401);
    }

    /**
     * @disabled
     *
     * @group AuthModule
     */
    public function wrongUserPasswordCannotLogIn(): void
    {
        $user = Sanctum::actingAs(
            User::factory()->create(['email_verified_at' => null]),
            ['*']
        );

        $this->json('POST', '/api/v1/auth/login', [
            'username' => $user->email,
            'password' => 'th!$_!$_n()t_ah_p@ssw0rd',
        ])->assertStatus(401);
    }
}
