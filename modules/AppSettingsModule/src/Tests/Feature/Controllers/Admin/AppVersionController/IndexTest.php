<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\AppVersionController;

use Appetiser\AppSettings\Models\AppVersion;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function itReturnUnauthorizedToGuestUser()
    {
        $this->getJson(route('app_settings.version-control.index'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnAllAppVersions(): void
    {
        $admin = User::factory()->create();

        AppVersion::insert([
            [
                'platform' => 'ios',
                'version' => '1',
                'upgrade_guide' => 'required',
            ],
            [
                'platform' => 'android',
                'version' => '1',
                'upgrade_guide' => 'recommended',
            ],
        ]);

        $this->actingAs($admin)
            ->getJson(route('app_settings.version-control.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'platform',
                        'version',
                        'upgrade_guide',
                        'title',
                        'message',
                        'store_url',
                    ],
                ],
            ])
            ->assertJsonCount(2, 'data');
    }
}
