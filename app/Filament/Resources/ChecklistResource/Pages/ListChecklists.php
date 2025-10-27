<?php

namespace App\Filament\Resources\ChecklistResource\Pages;

use App\Filament\Resources\ChecklistResource;
use App\Filament\Resources\TrimesterResource;
use App\Support\Filament\HasParentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChecklists extends ListRecords
{
    use HasParentResource;

    protected static string $resource = ChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make('Create To-Do')
                ->url(fn () => TrimesterResource::getUrl('weeks.checklists.create', [
                    'trimester' => $this->trimester,
                    'week' => $this->week,
                ])),
        ];
    }
}
