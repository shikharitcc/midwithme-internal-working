<?php

namespace Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages;

use Appetiser\AppSettings\Enums\Platform;
use Appetiser\AppSettings\Filament\Resources\AppVersionResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

class ListAppVersions extends ListRecords
{
    protected static string $resource = AppVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'ios' => Tab::make('iOS')
                ->modifyQueryUsing(fn ($query) => $query->where('platform', Platform::IOS)),

            'android' => Tab::make('Android')
                ->modifyQueryUsing(fn ($query) => $query->where('platform', Platform::ANDROID)),
        ];
    }
}
