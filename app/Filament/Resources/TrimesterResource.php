<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChecklistResource\Pages\CreateChecklist;
use App\Filament\Resources\ChecklistResource\Pages\EditChecklist;
use App\Filament\Resources\ChecklistResource\Pages\ListChecklists;
use App\Filament\Resources\TrimesterResource\Pages;
use App\Filament\Resources\WeekResource\Pages\CreateWeek;
use App\Filament\Resources\WeekResource\Pages\EditWeek;
use App\Filament\Resources\WeekResource\Pages\ListWeeks;
use App\Models\Trimester;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

class TrimesterResource extends Resource
{
    protected static ?string $model = Trimester::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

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
                TextColumn::make('name')
                    ->label('Week')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Date Created')
                    ->date('d-M-Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('Manage Weeks')
                    ->color('warning')
                    ->icon('heroicon-m-calendar-days')
                    ->url(
                        fn (Trimester $trimester): string => static::getUrl('weeks.index', [
                            'trimester' => $trimester->id,
                        ])
                    ),
            ])
            ->bulkActions([
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record->name;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTrimesters::route('/'),

            'weeks.index' => ListWeeks::route('/{trimester}/weeks'),
            'weeks.create' => CreateWeek::route('/{trimester}/weeks/create'),
            'weeks.edit' => EditWeek::route('/{trimester}/weeks/{record}/edit'),

            'weeks.checklists.index' => ListChecklists::route('/{trimester}/weeks/{week}/checklists'),
            'weeks.checklists.create' => CreateChecklist::route('/{trimester}/weeks/{week}/checklists/create'),
            'weeks.checklists.edit' => EditChecklist::route('/{trimester}/weeks/{week}/checklists/{record}/edit'),
        ];
    }
}
