<?php

namespace Appetiser\Payment\Tests\Feature\Controllers\V1\PaymentMethodController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * @test
     *
     * @group PaymentModule
     */
    public function userCanGetPaymentMethods()
    {
        $user = Sanctum::actingAs(
            User::factory()->create(['email_verified_at' => null]),
            ['*']
        );

        $response = $this->actingAs($user)
            ->getJson('/api/v1/auth/payment-methods');

        $response->assertSuccessful();
    }
}
