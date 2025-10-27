<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WhitelistEmailResource\Pages;
use App\Models\WhitelistEmail;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WhitelistEmailResource extends Resource
{
    protected static ?string $model = WhitelistEmail::class;

    protected static ?string $navigationIcon = 'heroicon-o-at-symbol';

    protected static ?string $navigationGroup = 'System Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        /** @var Admin $admin */
        $admin = auth()->user();

        return $table
            ->columns([
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.accountable_type_formatted')
                    ->label('User Type')
                    ->sortable(),
                TextColumn::make('blocked_at')
                    ->sortable()
                    ->label('Disabled')
                    ->date('d-M-Y')
                    ->timezone($admin->timezone),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('Disable')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->hidden(fn (WhitelistEmail $whitelistEmail): bool => ($whitelistEmail->blocked_at ? true : false))
                    ->requiresConfirmation()
                    ->action(function (WhitelistEmail $whitelistEmail) {
                        $whitelistEmail->update(['blocked_at' => now()]);
                        $whitelistEmail->save();

                        Notification::make()
                            ->success()
                            ->title('Whitelisted email disabled')
                            ->body('The email has been disabled successfully.')
                            ->send();
                    }),
                Tables\Actions\Action::make('Enable')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')->hidden(fn (WhitelistEmail $whitelistEmail): bool => ($whitelistEmail->blocked_at ? false : true))
                    ->requiresConfirmation()
                    ->action(function (WhitelistEmail $whitelistEmail) {
                        $whitelistEmail->update(['blocked_at' => null]);
                        $whitelistEmail->save();

                        Notification::make()
                            ->success()
                            ->title('Whitelisted email enabled')
                            ->body('The email has been enabled successfully.')
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWhitelistEmails::route('/'),
            // 'create' => Pages\CreateWhitelistEmail::route('/create'),
            // 'edit' => Pages\EditWhitelistEmail::route('/{record}/edit'),
        ];
    }
}
