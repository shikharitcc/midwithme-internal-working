<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\AppVersionController;

use Appetiser\AppSettings\Models\AppVersion;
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
        $this->postJson(route('app_settings.version-control.store'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itCanStoreNewAppVersion()
    {
        $admin = User::factory()
            ->create();

        $this->actingAs($admin)
            ->postJson(route('app_settings.version-control.store'), [
                'platform' => 'ios',
                'version' => '1',
                'upgrade_guide' => 'recommended',
                'title' => 'ios test',
                'message' => null,
                'store_url' => null,
            ])
            ->assertCreated();

        $this->assertDatabaseHas('app_versions', [
            'platform' => 'ios',
            'version' => '1',
            'title' => 'ios test',
        ]);
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnprocessableEntityForInvalidInput()
    {
        $admin = User::factory()
            ->create();

        // platform, version and upgrade guide are required
        $this->actingAs($admin)
            ->postJson(route('app_settings.version-control.store'), [
            ])
            ->assertUnprocessable(['platform', 'version', 'upgrade_guide']);

        // invalid platform
        $this->actingAs($admin)
            ->postJson(route('app_settings.version-control.store'), [
                'platform' => 'testing', // invalid
                'version' => '1',
                'upgrade_guide' => 'required',
            ])
            ->assertUnprocessable(['platform']);

        // invalid upgrade_guide
        $this->actingAs($admin)
            ->postJson(route('app_settings.version-control.store'), [
                'platform' => 'ios',
                'version' => '1',
                'upgrade_guide' => 'testing', // invalid
            ])
            ->assertUnprocessable(['upgrade_guide']);

        // invalid version, version is already exists
        AppVersion::create([
            'platform' => 'ios',
            'version' => '1',
            'upgrade_guide' => 'recommended',
        ]);
        $this->actingAs($admin)
            ->postJson(route('app_settings.version-control.store'), [
                'platform' => 'ios',
                'version' => '1',
                'upgrade_guide' => 'recommended',
            ])
            ->assertUnprocessable(['version']);
    }
}
