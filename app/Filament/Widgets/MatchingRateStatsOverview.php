<?php

namespace App\Filament\Widgets;

use App\Models\MumPairRequest;
use App\Models\StudentMidwife;
use App\Services\Filament\Widgets\MatchingStatsOverviewService;
use Appetiser\Admin\Filament\Widgets\StatsContainer;
use Appetiser\Admin\Filament\Widgets\StatsWidget;
use Appetiser\Payment\Enums\StripeAccountStatus;
use Illuminate\Support\Facades\DB;

class MatchingRateStatsOverview extends StatsContainer
{
    public ?string $title = 'Matching Rate';
    public int $columns = 3;
    protected int | string | array $columnSpan = 'full';


    protected function getStats(): array
    {
        $stats = new MatchingStatsOverviewService();
        
        $pairedConnectionsCountPast = $stats->getPairedConnectionsCount(7);
        $studentMidwivesPairedCount = $stats->getStudentMidwivesPairedCount(7);
        $subscriptionPast = $stats->getSubscriptionsCount(7);

        return [
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Paired Connections Count',
                    'value' => $stats->getPairedConnectionsCount(),
                    'btnText' => 'Connections',
                    'btnRoute' => route(
                    'filament.admin.resources.connections.index', 
                    [
                        'tableFilters[status][value]' => 'paired'
                    ]
                ),
                    'stats' => $pairedConnectionsCountPast > 0 ? "+$pairedConnectionsCountPast is past 7 days" : null,
                ],
            ],
            [
                'class' => StatsWidget::class,
                'props' => [    
                    'title' => 'Paired Students Midwives Count',
                    'value' => $stats->getStudentMidwivesPairedCount(),
                    'stats' => $studentMidwivesPairedCount > 0 ? "+$studentMidwivesPairedCount is past 7 days" : null,
                ]
            ],
            [
                'class' => StatsWidget::class,
                'props' => [
                    'title' => 'Subscribed Students Midwives Count',
                    'value' => $stats->getSubscriptionsCount(),
                    'stats' => $subscriptionPast > 0 ? "+$subscriptionPast is past 7 days" : null,
                ]
            ],
        ];
    }
}
