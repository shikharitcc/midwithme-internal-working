<?php

namespace Api\V1\HospitalController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function testCanViewAllHospitals(): void
    {
        $user = User::factory()->mum()->create();
        $this->actingAs($user)->getJson('/api/v1/hospitals')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    0 => [
                        'id',
                        'name',
                        'unit_code',
                        'latitude',
                        'longitude',
                    ],
                ],
            ]);
    }
}
