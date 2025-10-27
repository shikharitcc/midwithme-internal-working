<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HelpCentreResource\Pages;
use App\Models\HelpCentre;
use Filament\Forms\Form;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontFamily;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HelpCentreResource extends Resource
{
    protected static ?string $model = HelpCentre::class;

    protected static ?string $navigationIcon = 'heroicon-o-lifebuoy';

    protected static ?string $navigationGroup = 'Reports and Issues';

    protected static ?string $navigationLabel = 'Help Centre';

    protected static ?string $breadcrumb = 'Help Centre';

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
            TextEntry::make('user')->columnSpanFull()
                ->formatStateUsing(fn (HelpCentre $helpCenter) => $helpCenter->user->full_name),
            TextEntry::make('user')
                ->columnSpanFull()
                ->label('Reporter Email')
                ->fontFamily(FontFamily::Mono)
                ->copyable()
                ->copyMessage('Email Copied!')
                ->copyMessageDuration(1500)
                ->formatStateUsing(function (HelpCentre $helpCenter) {
                    return $helpCenter->user->email;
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
                SpatieMediaLibraryImageColumn::make('user.avatar')
                    ->defaultImageUrl(url('/assets/img/default-profile.png'))
                    ->visibility('private')
                    ->collection('avatar')
                    ->disk('s3')
                    ->circular()
                    ->label(''),

                TextColumn::make('user.first_name')
                    ->label('Reporter')
                    ->formatStateUsing(fn (HelpCentre $helpCentre): string => $helpCentre->user->full_name)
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

                TextColumn::make('created_at')
                    ->label('Date Submitted')
                    ->date('d-M-Y')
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
            'index' => Pages\ListHelpCentres::route('/'),
            'view' => Pages\ViewHelpCentre::route('/{record}'),
        ];
    }
}
