<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\DigitalDistributionController;

use Appetiser\AppSettings\Settings\AppStoreSettings;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnauthorizedToGuestUser()
    {
        $this->getJson(route('app_settings.digital-distribution.index'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itSuccessfullyFetchDigitalDistribution()
    {
        $admin = User::factory()->create();

        $appSetting = app(AppStoreSettings::class);
        $appSetting->store_url = 'http://ios.test';
        $appSetting->save();

        $this->actingAs($admin)
            ->getJson(route('app_settings.digital-distribution.index', ['platform' => 'ios']))
            ->assertOk()
            ->assertJson(['data' => [
                'platform' => 'ios',
                'store_url' => 'http://ios.test',
            ]]);
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnprocessableEntityWhenPassInvalidPlatform()
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->getJson(route('app_settings.digital-distribution.index', ['platform' => 'testing']))
            ->assertUnprocessable(['platform']);
    }
}
