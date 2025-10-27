<?php
namespace Appetiser\Admin\Filament\Widgets;

use Filament\Widgets\Widget;


class StatsContainer extends Widget
{
    protected static string $view = 'admin::filament.widgets.stats-container';

    public ?string $title = 'Stats Overview';

    /** @var array<string> List of Livewire widget classes */
    public array $widgets = [];
    public int $columns = 0;

    protected function getStats(): array
    {
        return [];
    }


    public function mount(?string $title = null, ?int $columns = null, array $widgets = []): void
    {
        
        if ($title !== null) {
            $this->title = $title;
        }

        if ($columns !== null) {
            $this->columns = $columns;
        }

        $this->widgets = $this->getStats(); // ✅ call subclass method here
    }

    protected function getViewData(): array
    {
        return [
            'title' => $this->title,
            'columns' => $this->columns,
            'widgets' => $this->widgets,
        ];
    }
}
