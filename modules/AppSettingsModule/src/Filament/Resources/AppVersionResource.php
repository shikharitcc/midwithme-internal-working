<?php

namespace Appetiser\AppSettings\Filament\Resources;

use Appetiser\AppSettings\Enums\Platform;
use Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages\CreateAppVersion;
use Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages\EditAppVersion;
use Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages\ListAppVersions;
use Appetiser\AppSettings\Filament\Resources\AppVersionResource\Pages\ViewAppVersion;
use Appetiser\AppSettings\Models\AppVersion;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppVersionResource extends Resource
{
    protected static ?string $model = AppVersion::class;

    protected static ?string $navigationIcon = 'heroicon-o-code-bracket';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 4;

    public ?string $activeTab = 'ios';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Version Details')
                    ->schema([
                        Select::make('platform')
                            ->options(
                                collect(Platform::getValues())->mapWithKeys(function ($value, $key) {
                                    return [$value => $value];
                                })->toArray()
                            )
                            ->required(),
                        TextInput::make('version')
                            ->required(),
                        TextInput::make('store_url')
                            ->required()
                            ->activeUrl(),
                    ])
                    ->columns(3),

                Section::make('Additional Details')
                    ->schema([
                        TextInput::make('title')
                            ->columnSpanFull()
                            ->required(),
                        Textarea::make('message')
                            ->columnSpanFull()
                            ->required()
                            ->autosize()
                            ->rows(4),
                    ])
                    ->columns(2),

                Section::make('Upgrade Guide')
                    ->schema([
                        RichEditor::make('upgrade_guide')
                            ->hiddenLabel()
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('version'),
                TextColumn::make('store_url'),
                TextColumn::make('title'),
                TextColumn::make('message')
                    ->limit(50),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->color('primary'),
                ViewAction::make('View Details'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAppVersions::route('/'),
            'create' => CreateAppVersion::route('/create'),
            'view' => ViewAppVersion::route('/{record}'),
            'edit' => EditAppVersion::route('/{record}/edit'),
        ];
    }
}
