<?php

namespace Appetiser\AppSettings\Tests\Feature\Controllers\Admin\PageSettingsController;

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
        $this->postJson(route('app_settings.admin.pages.store'))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itSuccessfullyStorePageContent()
    {
        $admin = User::factory()
            ->create();

        $this->actingAs($admin)
            ->postJson(route('app_settings.admin.pages.store'), [
                'type' => 'privacy',
                'content' => 'The quick brown fox',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('settings', [
            'group' => 'page-settings',
            'name' => 'privacy',
            'payload' => 'The quick brown fox',
        ]);
    }

    /**
     * @test
     *
     * @group AppSettingsModule
     */
    public function itReturnUnprocessableEntityForInvalidInputs()
    {
        $admin = User::factory()
            ->create();

        // required type and content
        $this->actingAs($admin)
            ->postJson(route('app_settings.admin.pages.store'), [
            ])
            ->assertUnprocessable(['type', 'content']);

        // invalid type
        $this->actingAs($admin)
            ->postJson(route('app_settings.admin.pages.store'), [
                'type' => 'testing',
                'content' => 'the quick brown fox',
            ])
            ->assertUnprocessable(['type']);
    }
}
