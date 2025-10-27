<?php

namespace Tests\Feature\Api\V1\StudentMidwife\Mums\ChecklistController;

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

    public function testCanViewMumChecklistBut(): void
    {
        Artisan::call('db:seed', [
            '--class' => ChecklistSeeder::class,
            '--force' => true,
        ]);

        $checklist = Checklist::first();

        $mum = User::factory()->mum()->create();
        $mum->accountable()->update(['is_checklist_shared' => true]);
        $checklists = Checklist::all();
        $user = User::factory()->studentMidwife()->create();

        $this->actingAs($user)
            ->getJson('/api/v1/student-midwives/mums/'.$mum->accountable_id.'/checklists/trimesters/'.$checklist->week->trimester->trimester_no)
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

    public function testViewMumChecklistButMumDoesNotShare(): void
    {
        $checklist = Checklist::factory()->count(5)->create();
        $mum = User::factory()->mum()->create();
        $user = User::factory()->studentMidwife()->create();

        $this->actingAs($user)
            ->getJson('/api/v1/student-midwives/mums/'.$mum->accountable_id.'/checklists/trimesters/'.$checklist[0]->week->trimester->trimester_no)
            ->assertUnauthorized();
    }
}
