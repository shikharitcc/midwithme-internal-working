<x-filament::page>
    <div class="flex flex-col gap-4">
        @livewire(\App\Filament\Widgets\SignUpStatsOverview::class)
        @livewire(\App\Filament\Widgets\FirstInteractionStatsOverview::class)
        @livewire(\App\Filament\Widgets\MatchingRateStatsOverview::class)
        @livewire(\App\Filament\Widgets\EngagementRateStatsOverview::class)
    </div>
</x-filament::page>
