<?php

namespace Appetiser\Reporting\Filament\Resources\ReportCategoryResource\Pages;

use Appetiser\Reporting\Filament\Resources\ReportCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReportCategory extends EditRecord
{
    protected static string $resource = ReportCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
