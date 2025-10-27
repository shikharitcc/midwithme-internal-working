<?php

namespace App\Filament\Resources\HelpCentreResource\Pages;

use App\Filament\Resources\HelpCentreResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHelpCentre extends EditRecord
{
    protected static string $resource = HelpCentreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
