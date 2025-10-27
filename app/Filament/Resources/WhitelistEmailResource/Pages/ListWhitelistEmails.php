<?php

namespace App\Filament\Resources\WhitelistEmailResource\Pages;

use App\Filament\Resources\WhitelistEmailResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWhitelistEmails extends ListRecords
{
    protected static string $resource = WhitelistEmailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
