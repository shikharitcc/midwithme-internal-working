<?php

namespace App\Filament\Clusters\Users\Resources\StudentMidwifeResource\Pages;

use App\Filament\Clusters\Users\Resources\StudentMidwifeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentMidwife extends EditRecord
{
    protected static string $resource = StudentMidwifeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->record->refresh();

        $this->form->fill($this->record->toArray());
    }
}
