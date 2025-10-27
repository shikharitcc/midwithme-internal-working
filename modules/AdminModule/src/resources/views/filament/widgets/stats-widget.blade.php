<x-filament::card>
    <div class="block">
        <div class="flex items-center justify-between">
            <div class="grid gap-y-2">
                <p class="fi-wi-stats-overview-stat-label text-sm font-medium text-gray-500 dark:text-gray-400">{{ $title }}</p>
                <p class="fi-wi-stats-overview-stat-value text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">{{ $value }}</p>
            </div>

            @if ($btnText)
            <x-filament::button
                tag="a"
                color="primary"
                size="sm"
                class="text-center"
                icon="heroicon-o-arrow-left-start-on-rectangle"
                href="{{ $btnRoute }}"
            >
                {{ $btnText }}
            </x-filament::button>
            @endif
        </div>
        @if ($stats)
        <div
            class="flex items-center gap-2 text-xs !text-green-500"
        >
            <span class="!text-success-500">{{ $stats }}</span>
            <x-filament::icon
                class="h-5 w-5 !text-success-500"
                icon="heroicon-o-arrow-trending-up"
            >
            </x-filament::icon>
        </div>
        @endif
    </div>
</x-filament::card>
