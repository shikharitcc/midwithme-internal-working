<?php

namespace App\Filament\Widgets;

use App\Services\Filament\Widgets\FirstInteractionStatsOverviewService;
use Appetiser\Admin\Filament\Widgets\StatsContainer;
use Appetiser\Admin\Filament\Widgets\StatsWidget;
use Appetiser\Admin\Filament\Widgets\StudentWidget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FirstInteractionStatsOverview extends StatsContainer
{
    public ?string $title = 'First Interaction Rate';
    public int $columns = 3;
    protected int | string | array $columnSpan = 'full';

  
    protected function getStats(): array
    {
        $stats = new FirstInteractionStatsOverviewService();
        $firstMessagePercentage = $stats->getMumsFirstMessageCount(true);
        $midwivesFirstMessagePercentage = $stats->getStudentMidwivesFirstResponseCount(true);

        return [
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Mums First Message Count',
                    'value' => $stats->getMumsFirstMessageCount(),
                    'stats' => $firstMessagePercentage > 0 ? "+$firstMessagePercentage% of Total Mums" : null,
                ],
            ],
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Students First Response Count',
                    'value' => $stats->getStudentMidwivesFirstResponseCount(),
                    'btnText' => 'Unreplied Messages',
                    'btnRoute' => route('filament.admin.resources.messages.index', [
                        'tableFilters[Response Date][value]' => 0
                    ]),
                    'stats' => $midwivesFirstMessagePercentage > 0 ? "+$midwivesFirstMessagePercentage% of first messages" : null,
                ]
            ],
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Average Student First Response Time',
                    'value' => $stats->getStudentMidwivesAverageResponse(),
                ]
            ],
        ];
    }
}