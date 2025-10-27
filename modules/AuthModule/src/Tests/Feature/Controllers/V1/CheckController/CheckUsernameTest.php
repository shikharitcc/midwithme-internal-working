<?php

namespace Appetiser\Auth\Tests\Feature\Controllers\V1\CheckController;

use Appetiser\Auth\Enums\ErrorCodes;
use Appetiser\Auth\Enums\UsernameType;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckUsernameTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group AuthModule
     */
    public function registeredUserCanCheckAccountExistViaEmail()
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $res = $this->json('POST', '/api/v1/auth/check-username', [
            'username' => $user->email,
        ]);

        $res->assertOk()
            ->assertJsonStructure([
                'data' => ['username'],
            ])
            ->assertJson([
                'data' => ['username' => $user->email],
            ]);

        $this->assertGuest();
    }

    /**
     * @test
     *
     * @group AuthModule
     */
    public function registeredUserCanCheckAccountExistViaPhoneNumber()
    {
        $user = User::factory()->create([
            'phone_number' => '+63945'.rand(1000000, 9999999),
            'phone_number_verified_at' => now(),
            'primary_username' => UsernameType::PHONE_NUMBER,
        ]);

        $this->json('POST', '/api/v1/auth/check-username', [
            'username' => $user->phone_number,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['username'],
            ])
            ->assertJson([
                'data' => ['username' => $user->phone_number],
            ]);

        $this->assertGuest();
    }

    /**
     * @disabled
     *
     * @group AuthModule
     */
    public function unverifiedPhoneNumberShouldNotAbleToLogin()
    {
        $user = User::factory()->create([
            'phone_number' => '+63945'.rand(1000000, 9999999),
            'phone_number_verified_at' => null,
        ]);

        $this->json('POST', '/api/v1/auth/check-username', [
            'username' => $user->phone_number,
        ])
            ->assertStatus(401)
            ->assertJson([
                'error_code' => ErrorCodes::UNVERIFIED_PHONE_NUMBER,
            ]);
    }

    /**
     * @disabled
     *
     * @group AuthModule
     */
    public function unverifiedEmailShouldNotAbleToLogin()
    {
        $user = User::factory()->create(['email_verified_at' => null]);

        $this->json('POST', '/api/v1/auth/check-username', [
            'username' => $user->email,
        ])
            ->assertStatus(401)
            ->assertJson([
                'error_code' => ErrorCodes::UNVERIFIED_EMAIL,
            ]);
    }

    /**
     * @test
     *
     * @group AuthModule
     */
    public function unregisteredUsernameShouldReturnNotFound()
    {
        // test unregistered number
        $this->json('POST', '/api/v1/auth/check-username', [
            'username' => 'invalid@email.com',
        ])->assertStatus(404);

        // test unregistered number
        $this->json('POST', '/api/v1/auth/check-username', [
            'username' => '+639451111111',
        ])->assertStatus(404);
    }

    /**
     * @test
     *
     * @group AuthModule
     */
    public function usernameIsRequired()
    {
        $this->json('POST', '/api/v1/auth/check-username')
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => ['username'],
            ]);
    }
}
