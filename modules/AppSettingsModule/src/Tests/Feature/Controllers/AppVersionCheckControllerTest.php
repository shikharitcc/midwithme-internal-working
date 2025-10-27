<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers;

use Appetiser\AppSettings\Models\AppVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppVersionCheckControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itSuccessfullyCheckTheAppVersion(): void
    {
        AppVersion::create([
            'platform' => 'ios',
            'version' => '1',
            'upgrade_guide' => 'required',
        ]);

        $this->getJson(route('app_settings.version-check', [
            'platform' => 'ios',
            'version' => '1',
        ]))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id', 'platform', 'version', 'upgrade_guide', 'title', 'message', 'store_url',
                ],
            ]);
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnprocessableEntityAsPlatformAndVersionIsRequiredField()
    {
        $this->getJson(route('app_settings.version-check', []))
            ->assertUnprocessable(['platform', 'version']);
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnNotFoundWhenPlatformAndVersionDoesNotExists()
    {
        $this->getJson(route('app_settings.version-check', [
            'platform' => 'ios',
            'version' => '1',
        ]))->assertNotFound();
    }
}
