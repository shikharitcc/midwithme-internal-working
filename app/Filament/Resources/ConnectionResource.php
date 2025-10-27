<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MessageResource\Connections;
use Filament\Resources\Resource;

class ConnectionResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationLabel = 'Connections';


    public static function getPages(): array
    {
        return [
            'index' => Connections::route('/'),
        ];
    }
}
