<?php

namespace Appetiser\Auth\Filament\Resources\UserResource\Pages;

use Appetiser\Auth\Filament\Resources\UserResource;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
