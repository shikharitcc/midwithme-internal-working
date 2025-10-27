<?php

namespace App\Filament\Clusters\Users\Resources\MumResource\Pages;

use App\Filament\Clusters\Users\Resources\MumResource;
use Filament\Resources\Pages\ListRecords;

class ListMums extends ListRecords
{
    protected static string $resource = MumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
