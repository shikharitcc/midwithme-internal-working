<div class="space-y-4">
    <h2 class="fi-wi-stats-overview-header-description overflow-hidden break-words text-sm text-gray-500 dark:text-gray-400">{{ $title }}</h2>
    <div class="fi-wi-stats-overview-stats-ctn grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-{{ $columns }}">
        @foreach ($widgets as $widget)
            @livewire($widget['class'], $widget['props'] ?? [])
        @endforeach
    </div>
</div>