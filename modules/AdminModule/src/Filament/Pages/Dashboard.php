<?php

namespace Appetiser\Admin\Filament\Pages;

use App\Services\Filament\Widgets\FirstInteractionStatsOverviewService;
use Appetiser\Admin\Filament\Widgets\StatsWidget;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'admin::filament.pages.dashboard';

    protected static ?string $title = 'Dashboard';

    protected static ?int $navigationSort = -2; // Order in sidebar

    protected $sections = [];

    protected static ?string $slug = '/';

    // public function mount(): void
    // {
    //     $firstInteractionService = new FirstInteractionStatsOverviewService();
        
    //     $this->sections = [
    //         [
    //             'title' => 'Sign Up Rate',
    //             'columns' => 4,
    //             'widgets' => [
    //                 StatsWidget::class,
    //                 StatsWidget::class,
    //                 StatsWidget::class,
    //             ],
    //         ],
    //         [
    //             'title' => 'First Interaction Stats',
    //             'columns' => 3,
    //             'widgets' => [
    //                 StatsWidget::class,
    //                 StatsWidget::class,
    //                 StatsWidget::class,
    //                 StatsWidget::class,
    //             ],
    //         ],
    //         // [
    //         //     'title' => 'Engagement Rate',
    //         //     'columns' => 2,
    //         //     'widgets' => [
    //         //         \App\Filament\Widgets\EngagementRateStatsOverview::class,
    //         //     ],
    //         // ],
    //         // Add more sections as needed...
    //     ];
    // }

    // protected function getViewData(): array
    // {
    //     return [
    //         'sections' => $this->sections,
    //     ];
    // }
}
