<?php

namespace Appetiser\Reporting\Filament\Resources\ReportCategoryResource\Pages;

use App\Support\Filament\RedirectToIndex;
use Appetiser\Reporting\Filament\Resources\ReportCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReportCategory extends CreateRecord
{
    use RedirectToIndex;

    protected static string $resource = ReportCategoryResource::class;
}
