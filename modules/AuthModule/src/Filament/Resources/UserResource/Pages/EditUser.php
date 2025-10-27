<?php

namespace Appetiser\Auth\Filament\Resources\UserResource\Pages;

use Appetiser\Auth\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected ?bool $hasUnsavedDataChangesAlert = true;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'User updated successfully.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
