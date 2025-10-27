<?php

namespace App\Filament\Resources\HelpCentreResource\Pages;

use App\Filament\Resources\HelpCentreResource;
use Filament\Resources\Pages\ListRecords;

class ListHelpCentres extends ListRecords
{
    protected static string $resource = HelpCentreResource::class;

    protected static ?string $title = 'Help Centre';
}
