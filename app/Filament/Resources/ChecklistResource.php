<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChecklistResource\Pages;
use App\Models\Checklist;
//use Filament\Forms;
use App\Models\Trimester;
use App\Models\Week;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ChecklistResource extends Resource
{
    public static string $parentResource = WeekResource::class;

    protected static ?string $model = Checklist::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'System Management';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('week_id')
                    ->label('Week No')
                    ->options(Week::pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                RichEditor::make('to_do')
                    ->label('To Do')
                    ->required()
                    ->columnSpan(2)
                    ->toolbarButtons([
                        'link',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('week.trimester.name')
                    ->label('Trimester')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('week.name')
                    ->label('Week')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('to_do')
                    ->label('To do')
                    ->limit(50)
                    ->formatStateUsing(fn (string $state): string => html_entity_decode(strip_tags($state)))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Date Created')
                    ->date('d-M-Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('week_id')
                    ->form([
                        Select::make('trimester')
                            ->label('Trimester')
                            ->options(Trimester::pluck('name', 'id'))
                            ->reactive()
                            ->dehydrated(true),

                        Select::make('week')
                            ->label('Week')
                            ->options(function ($livewire) {
                                return Week::when($livewire->tableFilters['week_id']['trimester'],
                                    fn ($query, $data) => $query->where('trimester_id', $data))
                                    ->pluck('name', 'id');
                            })
                            ->dehydrated(true),
                    ])->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['trimester'],
                                fn (Builder $query, $data): Builder => $query->whereHas('week', fn ($query) => $query->where('trimester_id', $data)),
                            )
                            ->when(
                                $data['week'],
                                fn (Builder $query, $data): Builder => $query->where('week_id', $data),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['trimester'] ?? null) {
                            $indicators[] = Tables\Filters\Indicator::make(Trimester::find($data['trimester'])->name);
                        }

                        if ($data['week'] ?? null) {
                            $indicators[] = Tables\Filters\Indicator::make(Week::find($data['week'])->name);
                        }

                        return $indicators;
                    })
                    ->hidden(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->url(fn (Checklist $checklist) => TrimesterResource::getUrl('weeks.checklists.edit', [
                        'trimester' => $checklist->week->trimester->id,
                        'record' => $checklist->id,
                        'week' => $checklist->week_id,
                    ])),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
        return mb_strimwidth(strip_tags($record->to_do), 0, 15, '...');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChecklists::route('/'),
            'create' => Pages\CreateChecklist::route('/create'),
        ];
    }
}
