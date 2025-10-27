<?php

namespace Tests\Feature\Api\V1\Mums\ChecklistController;

use App\Models\Checklist;
use Appetiser\Auth\Models\User;
use Database\Seeders\ChecklistSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ByTrimesterTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function testCanViewChecklist(): void
    {
        Artisan::call('db:seed', [
            '--class' => ChecklistSeeder::class,
            '--force' => true,
        ]);

        $checklist = Checklist::first();
        $user = User::factory()->mum()->create();
        $checklists = Checklist::all();

        $this->actingAs($user)
            ->getJson('/api/v1/mums/checklists/trimesters/'.$checklist->week->trimester->trimester_no)
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'trimester_no',
                    'created_at',
                    'updated_at',
                    'weeks' => [
                        0 => [
                            'name',
                            'week_no',
                            'checklists',
                        ],
                    ],
                ],
            ])
            ->assertJsonFragment($checklists->only(['week', 'to_do'])->toArray());
    }
}
