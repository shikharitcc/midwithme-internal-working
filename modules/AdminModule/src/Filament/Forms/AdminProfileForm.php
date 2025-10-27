<?php

namespace Appetiser\Admin\Filament\Forms;

use Appetiser\Admin\Models\Role;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;

class AdminProfileForm
{
    public static function get(): array
    {
        return [
            Section::make('Profile Information')
                ->description('Update your account profile information and email address.')
                ->aside()
                ->schema([
                    SpatieMediaLibraryFileUpload::make('avatar')
                        ->acceptedFileTypes(['image/*'])
                        ->label('Avatar')
                        ->collection('avatar')
                        ->visibility('private')
                        ->conversionsDisk('s3')
                        ->columnSpanFull()
                        ->maxSize(500)
                        ->disk('s3')
                        ->avatar()
                        ->imageEditor(),

                    TextInput::make('name')->required(),

                    TextInput::make('email')
                        ->label('Email Address')
                        ->email()
                        ->validationAttribute('email address')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->email(),
                ]),
        ];
    }

    public static function create()
    {
        return Section::make('Profile Information')
            ->description('Update your account profile information and email address.')
            ->schema([
                TextInput::make('name')
                    ->readOnly(fn (?Model $record) => ! blank($record))
                    ->string()
                    ->required(),
                TextInput::make('email')
                    ->label('Email Address')
                    ->readOnly(fn (?Model $record) => ! blank($record))
                    ->validationAttribute('email address')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->email(),
                Select::make('roles')
                    ->label('Admin role')
                    ->relationship(
                        name: 'roles',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query->where('guard_name', 'admin')
                    )
                    ->getSearchResultsUsing(static function (string $search) {
                        return Role::where('name', 'like', "%{$search}%")
                            ->pluck('id', 'name')
                            ->mapWithKeys(fn ($key, $item) => [$key => str($item)->replace('_', ' ')->title()])
                            ->toArray();
                    })
                    ->options(
                        Role::where('guard_name', 'admin')
                            ->pluck('id', 'name')
                            ->mapWithKeys(fn ($key, $item) => [$key => str($item)->replace('_', ' ')->title()])
                            ->toArray()
                    )
                    ->maxItems(1)
                    ->required()
                    ->multiple()
                    ->live(),
            ]);
    }
}
