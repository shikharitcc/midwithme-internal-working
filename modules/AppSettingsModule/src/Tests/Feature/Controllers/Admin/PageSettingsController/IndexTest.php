<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\PageSettingsController;

use Appetiser\AppSettings\Enums\Pages;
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
        $this->getJson(route('app_settings.admin.pages.index'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itSuccessfullyFetchPages()
    {
        $admin = User::factory()
            ->create();

        $this->actingAs($admin)
            ->getJson(route('app_settings.admin.pages.index'))
            ->assertJsonStructure([
                'data' => [
                    [
                        'type', 'content',
                    ],
                ],
            ])
            ->assertJsonCount(count(Pages::getValues()), 'data')
            ->assertOk();
    }
}
