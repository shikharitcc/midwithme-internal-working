<?php

namespace App\Filament\Resources\ChecklistResource\Pages;

use App\Filament\Resources\ChecklistResource;
use App\Filament\Resources\TrimesterResource;
use App\Support\Filament\HasParentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChecklist extends EditRecord
{
    use HasParentResource;

    protected static string $resource = ChecklistResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        if ($this->week->id) {
            return TrimesterResource::getUrl('weeks.checklists.index',
                [
                    'trimester' => $this->trimester->id,
                    'week' => $this->week->id,
                ]);
        }

        return parent::getRedirectUrl();
    }
}
