<?php

namespace Appetiser\Admin\Tests\Feature\Admin\ProfileController;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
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
        $this->getJson(route('admin.index'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AdminModule
     */
    public function shouldBeAbleToShowProfile()
    {
        $this->authenticateAdmin();
        $this->assertDatabaseCount('admins', 1);

        $this->getJson(route('admin.index'))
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
