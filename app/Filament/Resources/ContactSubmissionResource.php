<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactSubmissionResource\Pages;
use App\Models\ContactSubmission;
use Filament\Notifications\Notification;
use Filament\Forms\Form;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontFamily;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactSubmissionResource extends Resource
{
    protected static ?string $model = ContactSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationGroup = 'Reports and Issues';

    protected static ?string $navigationLabel = 'Contact Submissions';

    protected static ?string $breadcrumb = 'Contact Submissions';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        $infolist->record->load('attachments');

        return $infolist->schema([
            TextEntry::make('Email')
                ->columnSpanFull()
                ->label('Reporter Email')
                ->fontFamily(FontFamily::Mono)
                ->copyable()
                ->copyMessage('Email Copied!')
                ->copyMessageDuration(1500)
                ->formatStateUsing(function (ContactSubmission $contactSubmission) {
                    return $contactSubmission->user->email;
                }),
            TextEntry::make('subject')
                ->columnSpanFull(),
            TextEntry::make('description')
                ->columnSpanFull(),
            TextEntry::make('created_at')
                ->label('Date')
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

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([


                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),


                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->wrap(),
                SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'UNRESOLVED' => 'Unresolved',
                        'IN_PROGRESS' => 'In Progress',
                        'RESOLVED' => 'Resolved',
                    ])
                    ->afterStateUpdated(function ($record, $state) {
                        Notification::make()
                        ->title("Status has been updated successfully.")
                        ->success()
                        ->send();
                    })
                    ->placeholder("Select Status")
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Date Submitted')
                    ->date('F d, Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ]);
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
            'index' => Pages\ListContactSubmission::route('/'),
            'view' => Pages\ViewContactSubmission::route('/{record}'),
        ];
    }
}
