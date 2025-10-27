<?php

namespace Appetiser\Admin\Tests\Feature\Admin\ProfileController;

use Appetiser\Admin\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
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
        $this->putJson(route('admin.update', ['admin' => 1]))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AdminModule
     */
    public function shouldValidateMissingFields()
    {
        $admin = $this->authenticateAdmin();

        $this->putJson(route('admin.update', ['admin' => $admin->id]), [
            'email' => null,
            'name' => null,
        ])->assertUnprocessable();

        $this->putJson(route('admin.update', ['admin' => $admin->id]), [
            'email' => 'cmsadmin@storagepal.com',
            'name' => null,
        ])->assertUnprocessable();

        $this->putJson(route('admin.update', ['admin' => $admin->id]), [
            'email' => null,
            'name' => str()->random(),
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
            'name' => bcrypt('password'),
        ]);

        $this->putJson(route('admin.update', ['admin' => $admin->id]), [
            'email' => 'cmsadmin_updated@storagepal.com',
            'name' => 'Admin CMS - updated',
        ])
            ->assertOk()
            ->assertJson([
                'data' => [
                    'email' => 'cmsadmin_updated@storagepal.com',
                    'name' => 'Admin CMS - updated',
                ],
            ]);
    }
}
