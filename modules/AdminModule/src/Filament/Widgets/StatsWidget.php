<?php
namespace Appetiser\Admin\Filament\Widgets;

use App\Services\Filament\Widgets\FirstInteractionStatsOverviewService;
use Filament\Widgets\Widget;

class StatsWidget extends Widget
{
    protected static string $view = 'admin::filament.widgets.stats-widget';

    public string $title = '';
    public ?string $btnText = '';
    public ?string $btnRoute = '';
    public ?string $stats = '';
    public int|string $value = 0;

    public function mount(string $title, int|string $value = 0, ?string $btnText = null, ?string $btnRoute = null, ?string $stats = null): void
    {
        $this->title = $title;
        $this->value = $value;
        $this->btnText = $btnText;
        $this->btnRoute = $btnRoute;
        $this->stats = $stats;
    }

    protected function getViewData(): array
    {
        return [
            'title' => $this->title,
            'value' => $this->value,
            'btnText' => $this->btnText,
            'btnRoute' => $this->btnRoute,
            'stats' => $this->stats,
        ];
    }
}