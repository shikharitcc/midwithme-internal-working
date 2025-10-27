<?php

namespace Appetiser\Admin\Tests\Feature\Admin\AuthController;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MeTest extends TestCase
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
    public function shouldBeAbleToShowMe()
    {
        $this->authenticateAdmin();
        $this->assertDatabaseCount('admins', 1);

        $this->getJson(route('admin.me'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'email',
                    'created_at',
                ],
                'http_status',
                'success',
            ]);
    }
}
