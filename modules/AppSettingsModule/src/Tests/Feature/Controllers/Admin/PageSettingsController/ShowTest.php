<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\PageSettingsController;

use Appetiser\AppSettings\Settings\PageSettings;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnauthorizedToGuestUser()
    {
        $this->getJson(route('app_settings.admin.pages.show', ['pageType' => 'privacy']))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itSuccesfullyShowPageInformation()
    {
        $admin = User::factory()
            ->create();

        $pageSettings = app(PageSettings::class);
        data_set($pageSettings, 'privacy', 'the quick brown fox');
        $pageSettings->save();

        $this->actingAs($admin)
            ->getJson(route('app_settings.admin.pages.show', [
                'pageType' => 'privacy',
            ]))
            ->assertOk()
            ->assertJson([
                'data' => [
                    'type' => 'privacy',
                    'content' => 'the quick brown fox',
                ],
            ]);
    }
}
