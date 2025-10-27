<?php

namespace App\Filament\Resources\WhitelistEmailResource\Pages;

use App\Filament\Resources\WhitelistEmailResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWhitelistEmail extends EditRecord
{
    protected static string $resource = WhitelistEmailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
