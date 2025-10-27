<?php

namespace Appetiser\Payment\Tests\Feature\Controllers\V1\PaymentMethodController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @test
     *
     * @group PaymentModule
     */
    public function userCanSavePaymentMethod()
    {
        if (! config('cashier.key')) {
            $this->markTestIncomplete('Skipping. Cashier not set up.');
        }

        $user = Sanctum::actingAs(
            User::factory()->create(['email_verified_at' => null]),
            ['*']
        );

        $response = $this->actingAs($user)
            ->postJson('/api/v1/auth/payment-methods', ['source' => 'tok_visa']);

        $response->assertSuccessful()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'object',
                    'billing_details',
                    'card',
                    'created',
                    'customer',
                    'livemode',
                ],
            ]);
    }
}
