<?php

namespace Appetiser\Admin\Tests\Feature\Admin\AuthController;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CheckEmailTest extends TestCase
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
    public function shouldValidateMissingFields()
    {
        $this->postJson(route('admin.check-email'), [
            'email' => null,
        ])->assertUnprocessable();
    }

    /**
     * @test
     *
     * @group AdminModule
     */
    public function shouldBeAbleToCheckEmail()
    {
        $admin = $this->authenticateAdmin();
        $this->assertDatabaseCount('admins', 1);

        $this->postJson(route('admin.check-email'), [
            'email' => $admin->email,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'data' => ['email'],
                'http_status',
                'success',
            ])
            ->assertJson([
                'data' => [
                    'email' => $admin->email,
                ],
            ]);
    }
}
