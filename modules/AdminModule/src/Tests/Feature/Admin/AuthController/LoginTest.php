<?php

namespace Appetiser\Admin\Tests\Feature\Admin\AuthController;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        $this->ifAdminRouteRegistered();
    }

    /**
     * @test
     *
     * @group AdminModule
     */
    public function unauthenticatedAdmin()
    {
        $this->getJson(route('admin.me'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AdminModule
     */
    public function shouldValidateMissingFields()
    {
        $this->postJson(route('admin.login'), [
            'email' => null,
            'password' => null,
        ])->assertUnprocessable();

        $this->postJson(route('admin.login'), [
            'email' => 'cmsadmin@storagepal.com',
            'password' => null,
        ])->assertUnprocessable();

        $this->postJson(route('admin.login'), [
            'email' => null,
            'password' => str()->random(),
        ])->assertUnprocessable();
    }

    /**
     * @test
     *
     * @group AdminModule
     */
    public function shouldBeAbleToLoginAsAdmin()
    {
        $admin = $this->authenticateAdmin([
            'email' => 'cmsadmin@storagepal.com',
            'password' => bcrypt('password'),
        ]);

        $this->assertDatabaseCount('admins', 1);

        $this->postJson(route('admin.login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'user' => [
                        'id',
                        'name',
                        'email',
                        'created_at',
                    ],
                ],
                'http_status',
                'success',
            ]);
    }
}
