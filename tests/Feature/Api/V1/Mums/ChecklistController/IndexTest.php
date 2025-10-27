<?php

namespace Tests\Feature\Api\V1\Mums\ChecklistController;

use App\Models\Checklist;
use Appetiser\Auth\Models\User;
use Database\Seeders\ChecklistSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class IndexTest extends TestCase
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
        $checklists = Checklist::where('week_id', $checklist->week->week_no)->get();

        $this->actingAs($user)
            ->getJson('/api/v1/mums/checklists/weeks/'.$checklist->week->week_no)
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    0 => [
                        'id',
                        'to_do',
                        'created_at',
                        'updated_at',
                        'done_at',
                        'week' => [
                            'name',
                            'week_no',
                        ],
                    ]],
            ])
            ->assertJsonFragment($checklists->only(['week', 'to_do'])->toArray());
    }
}
