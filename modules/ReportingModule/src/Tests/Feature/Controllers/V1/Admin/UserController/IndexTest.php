<?php

namespace Appetiser\Reporting\Tests\Feature\Controllers\V1\Admin\UserController;

use Appetiser\Auth\Models\User;
use Appetiser\Reporting\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate()
    {
        /** @var User */
        $user = Sanctum::actingAs(
            User::factory()->create(['email_verified_at' => null]),
            ['*']
        );
        $token = $user->createToken(config('app.name'))->plainTextToken;

        return [$user, $token];
    }

    /**
     * @test
     *
     * @group ReportingModule
     */
    public function authenticatedUserCanViewReportList()
    {
        Report::factory()
            ->count(2)
            ->create();

        [, $token] = $this->authenticate();

        $response = $this->json('GET', '/api/v1/admin/report/users', [], ['Authorization' => "Bearer $token"]);
        $response->assertOk();
    }

    /**
     * @test
     *
     * @group ReportingModule
     */
    public function unauthenticatedUserCannotViewReportList()
    {
        User::factory()->create();

        $this->json('GET', '/api/v1/admin/report/users')
            ->assertStatus(401);
    }
}
