<?php

namespace App\Filament\Resources\ContactSubmissionResource\Pages;

use App\Filament\Resources\ContactSubmissionResource;
use Filament\Resources\Pages\ListRecords;

class ListContactSubmission extends ListRecords
{
    protected static string $resource = ContactSubmissionResource::class;

    protected static ?string $title = 'Contact Submission';
}
