<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\DigitalDistributionController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnauthorizedToGuestUser()
    {
        $this->postJson(route('app_settings.digital-distribution.store'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itSuccesfullyCreateDigitalDistribution()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->postJson(route('app_settings.digital-distribution.store', [
                'platform' => 'ios',
                'store_url' => 'http://url.test',
            ]))
            ->assertCreated();

        $this->assertDatabaseHas('settings', [
            'group' => 'app-store',
            'name' => 'store_url',
            'payload' => 'http://url.test',
        ]);
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnprocessableEntityWhenPlatformIsInvalid()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->postJson(route('app_settings.digital-distribution.store', [
                'platform' => 'testing',
            ]))
            ->assertUnprocessable(['platform']);
    }
}
