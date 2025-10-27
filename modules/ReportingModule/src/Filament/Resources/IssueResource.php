<?php

namespace Appetiser\Reporting\Filament\Resources;

use Appetiser\Reporting\Models\Issue;
use Exception;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class IssueResource extends Resource
{
    protected static ?string $model = Issue::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'Reports and Issues';

    protected static ?int $navigationSort = 4;

    protected static bool $shouldRegisterNavigation = false;

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['reporter']))
            ->defaultSort('created_at', 'DESC')
            ->columns([
                Tables\Columns\TextColumn::make('reporter.first_name')
                    ->formatStateUsing(function (Issue $issue) {
                        return $issue->reporter->full_name;
                    })
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('description')
                    ->toggleable()
                    ->sortable()
                    ->searchable()
                    ->wrap()
                    ->toggledHiddenByDefault(),
                Tables\Columns\TextColumn::make('is_resolved')
                    ->sortable()
                    ->label('Status')
                    ->getStateUsing(fn (Issue $issue) => $issue->is_resolved ? 'Resolved' : 'Not yet resolved')
                    ->badge()
                    ->color(fn ($state) => $state === 'Resolved' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->toggleable()
                    ->sortable()
                    ->toggledHiddenByDefault(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_resolved')
                    ->label('Status')
                    ->nullable()
                    ->placeholder('All issues')
                    ->trueLabel('Resolved')
                    ->falseLabel('Not yet resolved')
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_resolved', true),
                        false: fn (Builder $query) => $query->where('is_resolved', false),
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->button(),
                Tables\Actions\Action::make('resolve')
                    ->button()
                    ->visible(fn (Issue $issue) => ! $issue->is_resolved)
                    ->label('Resolve')
                    ->requiresConfirmation()
                    ->modalHeading('Resolve Issue')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Issue $issue, Tables\Actions\Action $action): void {
                        $issue->update(['is_resolved' => true]);
                        $action->success();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('resolve')->label('Resolve selected')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Resolve Issues')
                    ->modalIcon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Collection $records, Tables\Actions\BulkAction $action): void {
                        Issue::whereIn('id', $records->pluck('id')->toArray())
                            ->update(['is_resolved' => true]);
                        $action->success();
                    })
                    ->deselectRecordsAfterCompletion(),

            ])
            ->checkIfRecordIsSelectableUsing(
                fn (Issue $issue): bool => ! $issue->is_resolved
            );
    }

    public static function getPages(): array
    {
        return [
            'index' => IssueResource\Pages\ManageIssues::route('/'),
        ];
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        $infolist->record->loadMissing('attachments');

        return $infolist->schema([
            TextEntry::make('reporter')->columnSpanFull()
                ->formatStateUsing(fn (Issue $issue) => $issue->reporter->full_name),
            TextEntry::make('subject')
                ->columnSpanFull(),
            TextEntry::make('description')
                ->columnSpanFull(),
            TextEntry::make('created_at')
                ->label('Date')
                ->columnSpanFull(),
            TextEntry::make('is_resolved')
                ->label('Status')
                ->getStateUsing(fn (Issue $issue) => $issue->is_resolved ? 'Resolved' : 'Not yet resolved')
                ->badge()
                ->color(fn ($state) => $state === 'Resolved' ? 'success' : 'danger')
                ->columnSpanFull(),
            SpatieMediaLibraryImageEntry::make('attachments')
                ->visible($infolist->record->attachments->count())
                ->square()
                ->collection('attachments')
                ->columnSpanFull()
                ->openUrlInNewTab(),
        ]);
    }
}
