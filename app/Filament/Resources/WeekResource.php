<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChecklistResource\Pages\ListChecklists;
use App\Filament\Resources\WeekResource\Pages;
use App\Models\Week;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

class WeekResource extends Resource
{
    public static string $parentResource = TrimesterResource::class;

    protected static ?string $model = Week::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Lists';

    protected static bool $shouldRegisterNavigation = false;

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
                TextColumn::make('trimester.name')
                    ->label('Trimester')
                    ->searchable()
                    ->sortable(),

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
                SelectFilter::make('trimester')
                    ->label('Trimester')
                    ->relationship('trimester', 'name')
                    ->hidden(),
            ])
            ->actions([
                Tables\Actions\Action::make('Manage Checklists')
                    ->color('warning')
                    ->icon('heroicon-m-clipboard-document-list')
                    ->url(
                        fn (Week $week, $livewire): string => TrimesterResource::getUrl('weeks.checklists.index', [
                            'trimester' => $livewire->trimester?->id ?? $week->trimester_id,
                            'week' => $week->id,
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
            'index' => Pages\ListWeeks::route('/'),
            'create' => Pages\CreateWeek::route('/create'),

            'checklists.index' => ListChecklists::route('/{trimester}/weeks/{week}/checklists'),
        ];
    }
}
