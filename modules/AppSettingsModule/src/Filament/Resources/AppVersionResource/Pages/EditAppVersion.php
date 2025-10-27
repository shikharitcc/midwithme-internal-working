<?php

namespace Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages;

use Appetiser\AppSettings\Filament\Resources\AppVersionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAppVersion extends EditRecord
{
    protected static string $resource = AppVersionResource::class;

    protected ?bool $hasUnsavedDataChangesAlert = true;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return static::getResource()::getUrl('view', ['record' => $this->record]);
    }
}
