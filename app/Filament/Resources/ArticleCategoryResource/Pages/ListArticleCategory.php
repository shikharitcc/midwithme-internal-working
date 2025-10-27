<?php

namespace App\Filament\Resources\ArticleCategoryResource\Pages;

use App\Filament\Resources\ArticleCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListArticleCategory extends ListRecords
{
    protected static string $resource = ArticleCategoryResource::class;

    protected static ?string $title = 'Article Category';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Create New Article Category')
                ->modalSubmitActionLabel('Save Article Category')
                ->disableCreateAnother()
                ->icon('heroicon-o-plus'),
        ];
    }
}
