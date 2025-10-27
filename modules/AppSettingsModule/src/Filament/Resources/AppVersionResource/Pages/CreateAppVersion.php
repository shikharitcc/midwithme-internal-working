<?php

namespace Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages;

use Appetiser\AppSettings\Filament\Resources\AppVersionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppVersion extends CreateRecord
{
    protected static string $resource = AppVersionResource::class;

    protected ?bool $hasUnsavedDataChangesAlert = true;
}
