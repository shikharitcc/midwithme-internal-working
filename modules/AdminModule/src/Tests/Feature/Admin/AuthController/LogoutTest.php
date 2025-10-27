<?php

namespace Appetiser\Admin\Tests\Feature\Admin\AuthController;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LogoutTest extends TestCase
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
    public function shouldBeAbleToLogoutAsAdmin()
    {
        $this->authenticateAdmin();
        $this->assertDatabaseCount('admins', 1);

        $this->postJson(route('admin.logout'))
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'http_status',
                'success',
            ]);
    }
}
