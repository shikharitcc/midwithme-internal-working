<?php

namespace Appetiser\Admin\Filament\Forms;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminPasswordForm
{
    public static function get(): array
    {
        return [
            Section::make('Update Password')
                ->description('Ensure you account is using long, random password to stay secure.')
                ->aside()
                ->schema([
                    TextInput::make('current_password')
                        ->label('Current Password')
                        ->password()
                        ->required()
                        ->currentPassword()
                        ->autocomplete('off')
                        ->revealable(filament()->arePasswordsRevealable())
                        ->requiredWith('password')
                        ->validationAttribute('current password'),

                    TextInput::make('password')
                        ->label('New Password')
                        ->password()
                        ->revealable(filament()->arePasswordsRevealable())
                        ->rule(Password::default())
                        ->requiredWith('current_password')
                        ->autocomplete('new-password')
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->dehydrateStateUsing(fn ($state): string => Hash::make($state))
                        ->same('new_password_confirmation')
                        ->validationAttribute('new password'),

                    TextInput::make('new_password_confirmation')
                        ->label('Confirm Password')
                        ->password()
                        ->revealable(filament()->arePasswordsRevealable())
                        ->required()
                        ->dehydrated(false)
                        ->validationAttribute('new password confirmation'),
                ]),
        ];
    }

    public static function create(): Section
    {
        return Section::make('Admin Password')
            ->description('Ensure you account is using long, random password to stay secure.')
            ->schema([
                TextInput::make('password')
                    ->label('New Password')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->rule(Password::default())
                    ->autocomplete('new-password')
                    ->dehydrated(fn ($state): bool => filled($state))
                    ->dehydrateStateUsing(fn ($state): string => Hash::make($state))
                    ->same('new_password_confirmation')
                    ->validationAttribute('new password'),

                TextInput::make('new_password_confirmation')
                    ->label('Confirm Password')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->required()
                    ->dehydrated(false)
                    ->validationAttribute('new password confirmation'),
            ]);
    }
}
