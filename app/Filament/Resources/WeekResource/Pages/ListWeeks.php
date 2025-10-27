<?php

namespace App\Filament\Resources\WeekResource\Pages;

use App\Filament\Resources\WeekResource;
use App\Support\Filament\HasParentResource;
use Filament\Resources\Pages\ListRecords;

class ListWeeks extends ListRecords
{
    use HasParentResource;

    protected static string $resource = WeekResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
