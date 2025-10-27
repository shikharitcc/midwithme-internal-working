<?php

namespace Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages;

use Appetiser\AppSettings\Filament\Resources\AppVersionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class ViewAppVersion extends ViewRecord
{
    protected static string $resource = AppVersionResource::class;

    public function getTitle(): string|Htmlable
    {
        $version = $this->record->version;

        return new HtmlString("App Version: <u class='text-primary'>v$version</u>");
    }

    /**
     * @return array<Action | ActionGroup>
     */
    protected function getHeaderActions(): array
    {
        $version = $this->record->version;

        return [
            DeleteAction::make(),
            EditAction::make('edit')->label("Edit (v$version)"),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Version Details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('platform')
                            ->color('primary')
                            ->weight('bold')
                            ->formatStateUsing(fn (string $state): string => str($state)->title()),

                        TextEntry::make('version')
                            ->weight('bold')
                            ->color('primary'),

                        TextEntry::make('store_url')
                            ->weight('bold')
                            ->color('primary')
                            ->url(fn ($state) => $state, true),
                    ]),

                Section::make()
                    ->schema([
                        TextEntry::make('title'),
                        TextEntry::make('message'),
                    ]),

                Section::make('Upgrade Guide')
                    ->schema([
                        TextEntry::make('upgrade_guide')
                            ->columnSpanFull()
                            ->hiddenLabel()
                            ->markdown(),
                    ])
                    ->columnSpanFull(),
            ])->columns(3);
    }
}
