<?php

namespace Tests\Feature\Filament\Widgets;

use App\Enums\UserType;
use App\Filament\Widgets\SignUpStatsOverview;
use App\Services\Filament\Widgets\SignUpStatsOverviewService;
use App\Services\HubSpotService;
use Appetiser\Admin\Models\Admin;
use Appetiser\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\Feature\Api\V1\BaseTestCase;
use Tests\TestCase;

class SignUpStatsOverviewTest extends BaseTestCase
{
    use RefreshDatabase;
    use WithFaker;
        /**
     * @var \App\Services\HubspotService|\PHPUnit\Framework\MockObject\MockObject
     */
    protected $hubspot;


    protected function setUp(): void
    {
        parent::setUp();

        // This runs before each test
        $this->hubspot = $this->createMock(HubSpotService::class);
        config(['services.hubspot.access_key' => 'test_key']);
        config(['services.hubspot.enabled' => false]);

        // Bind the mock into Laravel’s container
        $this->app->instance(HubSpotService::class, $this->hubspot);
    }
    
    public function test_dashboard_can_show_total_student_midwives_count_stats_overview(): void
    {
        $service = new SignUpStatsOverviewService;

        $this->registerUsers(UserType::STUDENT_MIDWIFE);

        $this->actingAs(Admin::factory()->create());

        $component = Livewire::test(SignUpStatsOverview::class);
 
        $component->assertStatus(200);
        $component->assertSee('Total Student Midwives');

        $this->assertEquals(2, $service->getTotalStudentMidwivesCount());
    }

    public function test_dashboard_can_show_total_mums_count_stats_overview(): void
    {
        $service = new SignUpStatsOverviewService;

        $this->registerUsers(UserType::MUM);

        $this->actingAs(Admin::factory()->create());

        $component = Livewire::test(SignUpStatsOverview::class);
 
        $component->assertStatus(200);
        $component->assertSee('Total Mums');

        $this->assertEquals(2, $service->getTotalMumsCount());
    }

    public function test_dashboard_can_show_student_midwives_onboarded_percentage_stats_overview(): void
    {
        $service = new SignUpStatsOverviewService;

        $this->registerUsers(UserType::STUDENT_MIDWIFE, 3);

        $totalStudentMidwivesCount = $service->getTotalStudentMidwivesCount();
        $totalStudentMidwivesOnboardedCount = $service->getTotalStudentMidwivesOnboardedCount();

        $studentMidwivesOnboardedPercentage = $service->calculatePercentage(
            value: $totalStudentMidwivesOnboardedCount,
            totalValue: $totalStudentMidwivesCount
        );

        $this->actingAs(Admin::factory()->create());

        $component = Livewire::test(SignUpStatsOverview::class);
 
        $component->assertStatus(200);
        $component->assertSee('Mums Onboarded Percentage');

        $this->assertEquals(25, $studentMidwivesOnboardedPercentage);
    }

    public function test_dashboard_can_show_mums_onboarded_percentage_stats_overview(): void
    {
        $service = new SignUpStatsOverviewService;

        $this->registerUsers(UserType::MUM, 2);

        $totalMumsCount = $service->getTotalMumsCount();
        $totalMumsOnboardedCount = $service->getTotalMumsOnboardedCount();

        $mumsOnboardedPercentage = $service->calculatePercentage(
            value: $totalMumsOnboardedCount,
            totalValue: $totalMumsCount
        );

        $this->actingAs(Admin::factory()->create());

        $component = Livewire::test(SignUpStatsOverview::class);
 
        $component->assertStatus(200);
        $component->assertSee('Mums Onboarded Percentage');

        $this->assertEquals(33, $mumsOnboardedPercentage);
    }

    private function registerUsers(string $userType, $preOnboardedUsersCount = 1): void
    {
        $password = 'Password123#';

        for ($i=0; $i < $preOnboardedUsersCount; $i++) { 
            $this->post('/api/v1/auth/register', [
                'email' => $this->faker()->email(),
                'password' => $password,
                'password_confirmation' => $password,
                'role' => $userType,
            ])
                ->assertOk();
        }

        $onboardedUserResponse = $this->post('/api/v1/auth/register', [
            'email' => $this->faker()->email(),
            'password' => $password,
            'password_confirmation' => $password,
            'role' => $userType,
        ])
            ->assertOk();

        $onboardedUserId = $onboardedUserResponse->json()['data']['user']['id'];

        $onboardedUser = User::find($onboardedUserId);

        $this->actingAs($onboardedUser);

        $this->post('/api/v1/auth/onboarding/complete')
            ->assertOk();

        $this->resetAuth();

        $toBeDeletedUserResponse = $this->post('/api/v1/auth/register', [
            'email' => $this->faker()->email(),
            'password' => $password,
            'password_confirmation' => $password,
            'role' => $userType,
        ])
            ->assertOk();

        $toBeDeletedUserId = $toBeDeletedUserResponse->json()['data']['user']['id'];

        $toBeDeletedUser = User::find($toBeDeletedUserId);

        $this->actingAs($toBeDeletedUser);

        $verificationTokenResponse = $this->post('/api/v1/auth/account/verification-token', [
            'password' => $password
        ])
            ->assertOk();

        $this->delete('/api/v1/auth/account', [], [
            'Verification-Token' => $verificationTokenResponse->json()['data']['token']
        ])
            ->assertOk();
    }
}
