<?php

namespace Appetiser\Auth\Filament\Resources;

use Appetiser\Auth\Filament\Resources\UserResource\Pages\EditUser;
use Appetiser\Auth\Filament\Resources\UserResource\Pages\ListUsers;
use Appetiser\Auth\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static bool $shouldSkipAuthorization = true;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'System Management';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                SpatieMediaLibraryFileUpload::make('avatar')
                    ->acceptedFileTypes(['image/*'])
                    ->label('Avatar')
                    ->collection('avatar')
                    ->visibility('private')
                    ->conversionsDisk('s3')
                    ->columnSpanFull()
                    ->maxSize(500)
                    ->required()
                    ->disk('s3')
                    ->avatar()
                    ->imageEditor()
                    ->alignCenter(),

                Section::make()
                    ->schema([
                        TextInput::make('first_name')
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->required()
                            ->string(),

                        TextInput::make('last_name')
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->required()
                            ->string(),

                        TextInput::make('email')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->required()
                            ->string()
                            ->email(),

                        TextInput::make('phone_number')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->required()
                            ->string(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->defaultImageUrl(url('/assets/img/default-profile.png'))
                    ->visibility('private')
                    ->collection('avatar')
                    ->disk('s3')
                    ->circular(),
                TextColumn::make('full_name')
                    ->searchable(query: function (Builder $query, string $search) {
                        return $query->search($search);
                    }),
                TextColumn::make('email'),
                TextColumn::make('phone_number'),
                TextColumn::make('created_at')
                    ->label('Joined date')
                    ->date('d-M-Y'),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => ListUsers::route('/'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
