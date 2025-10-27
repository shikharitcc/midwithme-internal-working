<?php

namespace Appetiser\Admin\Tests;

use Appetiser\Admin\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    public function authenticateAdmin($params = [])
    {
        return Sanctum::actingAs(Admin::factory()->create($params), ['*'], 'admin');
    }

    public function ifAdminRouteRegistered()
    {
        $adminRoutePath = base_path('routes/admin.php');

        if (! str_contains(file_get_contents($adminRoutePath), 'Admin::routes')) {
            $this->markTestSkipped(
                'Admin route not registerd. https://gitlab.com/appetiser/baseplate/backend/admin-module#usage'
            );
        }
    }
}
