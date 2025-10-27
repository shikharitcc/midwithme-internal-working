<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MessageResource\ListMessages;
use App\Filament\Resources\MessageResource\Pages;
use App\Models\HelpCentre;
use Appetiser\Chat\Models\Message;
use Filament\Forms\Form;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontFamily;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MessageResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Messages';


    public static function getPages(): array
    {
        return [
            'index' => ListMessages::route('/'),
        ];
    }
}
