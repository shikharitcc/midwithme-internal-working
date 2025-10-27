<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Mums\MumController;

use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function testCanViewMumProfile(): void
    {
        $mum = User::factory()->mum()->create();
        $user = User::factory()->studentMidwife()->create();

        $this->actingAs($user)
            ->getJson('/api/v1/student-midwives/mums/'.$mum->accountable_id)
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'about',
                    'created_at',
                    'account',
                    'mum_pregnancy',
                    'location',
                    'mum_pair_request',
                ],
            ])
            ->assertJsonFragment($mum->accountable->only(['id', 'about', 'created_at']));
    }
}
