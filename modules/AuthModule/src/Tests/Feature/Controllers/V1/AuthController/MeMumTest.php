<?php

namespace Appetiser\Auth\Tests\Feature\Controllers\V1\AuthController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MeMumTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @group AuthModule
     */
    public function testAuthenticatedUserCanGetUserDetails(): void
    {
        $user = Sanctum::actingAs(
            User::factory()->mum()->create(['email_verified_at' => null]),
            ['*']
        );
        $token = $user->createToken(config('app.name'))->plainTextToken;

        $this->json('GET', '/api/v1/auth/me', [
            'include' => [
                'accountable.currentMumPregnancy',
            ],
        ], [
            'Authorization' => "Bearer $token",
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['id', 'first_name', 'last_name', 'email', 'created_at', 'updated_at'],
            ])
            ->assertJson([
                'data' => [
                    'id' => $user->id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'account' => [
                        'id' => $user->accountable->id,
                        'about' => null,
                        'mum_pregnancy' => null,
                    ],
                ],
            ]);
    }

    /**
     * @group AuthModule
     */
    public function testUnauthenticatedUserCannotGetUserDetails(): void
    {
        $this->json('GET', '/api/v1/auth/me')->assertStatus(401);
    }
}
