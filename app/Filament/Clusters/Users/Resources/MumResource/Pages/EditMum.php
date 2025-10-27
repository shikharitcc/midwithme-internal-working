<?php

namespace App\Filament\Clusters\Users\Resources\MumResource\Pages;

use App\Filament\Clusters\Users\Resources\MumResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMum extends EditRecord
{
    protected static string $resource = MumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
