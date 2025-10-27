<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HospitalResource\Pages;
use App\Models\Hospital;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use stdClass;

class HospitalResource extends Resource
{
    protected static ?string $model = Hospital::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Lists';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('#')
                    ->getStateUsing(
                        static function (stdClass $rowLoop, HasTable $livewire): string {
                            return (string) (
                                $rowLoop->iteration +
                                ($livewire->tableRecordsPerPage * (
                                    $livewire->paginators['page'] - 1
                                ))
                            );
                        }
                    ),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('unit_code')
                    ->searchable()
                    ->sortable(),
                SelectColumn::make('category')
                    ->label('Category')
                    ->options([
                        'CoCE_NOT_SUPPORTED' => 'CoCE Not Supported',
                        'CoCE_LIMITED_SUPPORT' => 'CoCE Supported (Limited)',
                        'PLACEMENT_RESTRICTIONS' => 'Placement Restrictions',
                        'NO_RESITRICTIONS' => 'No Restrictions',
                        'UNKNOWN_UNCONFIRMED' => 'Unknown/Unconfirmed',
                    ])
                    ->afterStateUpdated(function ($record, $state) {
                        Notification::make()
                        ->title("Category has been updated successfully.")
                        ->success()
                        ->send();
                    })
                    ->placeholder("Select Category")
                    ->sortable()
                    ->searchable(),
                TextColumn::make('latitude'),
                TextColumn::make('longitude'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->paginated([5, 10, 25, 50]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHospitals::route('/'),
        ];
    }
}
