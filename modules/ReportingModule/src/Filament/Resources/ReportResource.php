<?php

namespace Appetiser\Reporting\Filament\Resources;

use App\Models\Mum;
use App\Models\StudentMidwife;
use Appetiser\Auth\Models\User;
use Appetiser\Admin\Models\Admin;
use Appetiser\Reporting\Models\Report;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontFamily;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-circle';

    protected static ?string $navigationGroup = 'Reports and Issues';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        /** @var Admin $admin */
        $admin = auth()->user();
        
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['reporter.avatar', 'reason', 'reportable']))
            ->defaultSort('created_at', 'DESC')
            ->columns([
                Tables\Columns\TextColumn::make('reporter.first_name')
                    ->formatStateUsing(function (Report $report) {
                        return $report->reporter->full_name;
                    })
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('reportable')
                    ->label('Reported')
                    ->formatStateUsing(function (Report $report) {
                        if ($report->reportable instanceof User) {
                            return $report->reportable->full_name;
                        }
                        if ($report->reportable instanceof Mum) {
                            return $report->reportable->account->full_name;
                        }
                        if ($report->reportable instanceof StudentMidwife) {
                            return $report->reportable->account->full_name;
                        }

                        return null;
                    }),
                Tables\Columns\TextColumn::make('reportable_type')
                    ->label('Reported Type')
                    ->formatStateUsing(function (Report $report) {
                        if ($report->reportable instanceof User) {
                            return 'User';
                        }
                        if ($report->reportable instanceof Mum) {
                            return 'Mum';
                        }
                        if ($report->reportable instanceof StudentMidwife) {
                            return 'Student Midwife';
                        }

                        return null;
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reason.label')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Submitted')
                    ->sortable()
                    ->date('d-M-Y')
                    ->timezone($admin->timezone),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->button(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        /** @var Admin $admin */
        $admin = auth()->user();

        $infolist->record->loadMissing('attachments');

        return $infolist->schema([
            TextEntry::make('reporter')->columnSpanFull()
                ->formatStateUsing(function (Report $report) {
                    return $report->reporter->full_name;
                }),
            TextEntry::make('reporter')
                ->columnSpanFull()
                ->label('Reporter Email')
                ->fontFamily(FontFamily::Mono)
                ->formatStateUsing(function (Report $report) {
                    return $report->reporter->email;
                }),
            TextEntry::make('reportable')
                ->columnSpanFull()
                ->label('Reported')
                ->formatStateUsing(function (Report $report) {
                    if ($report->reportable instanceof User) {
                        return $report->reportable->full_name;
                    }
                    if ($report->reportable instanceof Mum) {
                        return $report->reportable->account->full_name;
                    }
                    if ($report->reportable instanceof StudentMidwife) {
                        return $report->reportable->account->full_name;
                    }

                    return null;
                }),
            TextEntry::make('reportable')
                ->columnSpanFull()
                ->label('Reported User Email')
                ->fontFamily(FontFamily::Mono)
                ->formatStateUsing(function (Report $report) {
                    if ($report->reportable instanceof User) {
                        return $report->reportable->email;
                    }
                    if ($report->reportable instanceof Mum) {
                        return $report->reportable->account->email;
                    }
                    if ($report->reportable instanceof StudentMidwife) {
                        return $report->reportable->account->email;
                    }

                    return null;
                })
                ->visible(function (Report $report) {
                    return ($report->reportable instanceof User) ||
                        ($report->reportable instanceof Mum) ||
                        ($report->reportable instanceof StudentMidwife);
                }),
            TextEntry::make('reason.label')
                ->columnSpanFull(),
            TextEntry::make('description')
                ->columnSpanFull(),
            TextEntry::make('created_at')
                ->label('Date')
                ->date('d-M-Y')
                ->timezone($admin->timezone)
                ->columnSpanFull(),
            RepeatableEntry::make('attachments')
                ->columnSpanFull()
                ->contained(false)
                ->grid(6)
                ->schema([
                    ImageEntry::make('original_url')
                        ->view('filament.pages.image-preview'),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ReportResource\Pages\ManageReports::route('/'),
            'view' => ReportResource\Pages\ViewReport::route('/{record}'),
        ];
    }
}
