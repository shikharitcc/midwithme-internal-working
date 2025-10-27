<?php

namespace App\Filament\Widgets;

use App\Services\Filament\Widgets\SignUpStatsOverviewService;
use Appetiser\Admin\Filament\Widgets\StatsContainer;
use Appetiser\Admin\Filament\Widgets\StatsWidget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SignUpStatsOverview extends StatsContainer
{
    public ?string $title = 'Sign Up Rate';
    public int $columns = 4;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $signUpStatsOverviewService = new SignUpStatsOverviewService;

        $totalStudentMidwivesCount = $signUpStatsOverviewService->getTotalStudentMidwivesCount();
        $totalStudentMidwivesCountPast = $signUpStatsOverviewService->getTotalStudentMidwivesCount(7);
        $totalStudentMidwivesOnboardedCount = $signUpStatsOverviewService->getTotalStudentMidwivesOnboardedCount();
        
        $totalMumsCount = $signUpStatsOverviewService->getTotalMumsCount();
        $totalMumsCountPast = $signUpStatsOverviewService->getTotalMumsCount(7);
        $totalMumsOnboardedCount = $signUpStatsOverviewService->getTotalMumsOnboardedCount();

        $studentMidwivesOnboardedPercentage = $signUpStatsOverviewService->calculatePercentage(
            value: $totalStudentMidwivesOnboardedCount,
            totalValue: $totalStudentMidwivesCount
        );

        $mumsOnboardedPercentage = $signUpStatsOverviewService->calculatePercentage(
            value: $totalMumsOnboardedCount,
            totalValue: $totalMumsCount
        );

        return [
            
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Total Mums-to-be',
                    'value' => $totalMumsCount,
                    'stats' => $totalStudentMidwivesCountPast > 0 ? "+$totalMumsCountPast in the past 7 days" : null,
                ],
            ],
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Mums Onboarded Percentage',
                    'value' => "{$mumsOnboardedPercentage}%",
                ],
            ],
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Total Student Midwives',
                    'value' => $totalStudentMidwivesCount,
                    'stats' => $totalStudentMidwivesCountPast > 0 ? "+$totalStudentMidwivesCountPast in the past 7 days" : null,
                ],
            ],
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Students Onboarded Percentage',
                    'value' => "{$studentMidwivesOnboardedPercentage}%",
                ],
            ],
            
        ];
    }
}
