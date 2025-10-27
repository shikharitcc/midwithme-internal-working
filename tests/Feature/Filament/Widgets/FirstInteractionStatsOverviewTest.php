<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\FirstInteractionStatsOverview;
use App\Services\Filament\Widgets\FirstInteractionStatsOverviewService;
use Appetiser\Admin\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\TestCase;

class FirstInteractionStatsOverviewTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_dashboard_can_show_total_student_midwives_count_stats_overview(): void
    {
        $service = new FirstInteractionStatsOverviewService;

        $this->actingAs(Admin::factory()->create());

        $component = Livewire::test(FirstInteractionStatsOverview::class);
 
        $component->assertStatus(200);
        $component->assertSee('Mums First Message Count');

        $this->assertEquals(0, $service->getMumsFirstMessageCount());
    }
}
