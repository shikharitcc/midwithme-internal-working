<?php

namespace App\Filament\Clusters\Users\Resources;

use App\Filament\Clusters\Users;
use App\Filament\Clusters\Users\Resources\StudentMidwifeResource\Pages;
use App\Forms\Components\GooglePlaceField;
use App\Models\Hospital;
use App\Models\Interest;
use App\Models\StudentMidwife;
use Appetiser\Admin\Models\Admin;
use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\SearchLocation\Contracts\Places\Place;
use Appetiser\SearchLocation\Facades\Places;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\HtmlString;

class StudentMidwifeResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $cluster = Users::class;

    protected static ?string $navigationLabel = 'Student Midwives';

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
                Tabs::make('Tabs')
                    ->tabs([
                        Tabs\Tab::make('Name & Education')
                            ->schema([
                                Forms\Components\Grid::make(1)
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('first_name')
                                                    ->required()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('last_name')
                                                    ->required()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('preferred_name')
                                                    ->required()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('email')
                                                    ->required()
                                                    ->maxLength(255),
                                            ]),
                                        Forms\Components\TextInput::make('accountable.university')
                                            ->label('University or course')
                                            ->maxLength(255)
                                            ->disabled(),
                                    ]),
                            ]),
                        Tabs\Tab::make('About')
                            ->schema([
                                Forms\Components\Grid::make(1)
                                    ->relationship('accountable')
                                    ->schema([
                                        Forms\Components\MarkdownEditor::make('about')
                                            ->required(),
                                    ]),
                            ]),
                        Tabs\Tab::make('Hospitals & Location')
                            ->schema([
                                Forms\Components\Grid::make(1)
                                    ->relationship('accountable')
                                    ->schema(function (User $user) {
                                        return [
                                            Forms\Components\Grid::make(1)
                                                ->relationship('location')
                                                ->schema([
                                                    GooglePlaceField::make('place_id')
                                                        ->placeholder('Search address')
                                                        ->label('Home Location')
                                                        ->columnSpanFull()
                                                        ->searchable()
                                                        ->searchDebounce(500)
                                                        ->required()
                                                        ->saveRelationshipsUsing(function (GooglePlaceField $component, ?string $state) use ($user) {
                                                            if ($state === null) {
                                                                return;
                                                            }

                                                            /** @var Place $place */
                                                            $place = Places::getPlaceDetails($state);

                                                            $location = array_merge($place->toArray(), ['address' => $place->formatted()]);

                                                            $user->accountable->setLocation(
                                                                latitude: $place->lat(),
                                                                longitude: $place->lng(),
                                                                location: $location,
                                                            );
                                                        })
                                                        ->preload(),
                                                ]),
                                            Forms\Components\Grid::make(1)
                                                ->schema([
                                                    Forms\Components\Select::make('can_travel_up_to_radius')
                                                    ->label("I'm happy to travel up to")
                                                    ->options(config('can_travel.up_to_radius'))
                                                    ->searchable()
                                                ]),
                                            Forms\Components\Grid::make(1)
                                                ->schema([
                                                    Forms\Components\Select::make('studentMidwifeHospitals')
                                                        ->label('Hospital restrictions')
                                                        ->multiple()
                                                        ->relationship('studentMidwifeHospitals', 'interest_id')
                                                        ->searchable()
                                                        ->options(fn () => Hospital::orderBy('id')->get()->pluck('name', 'id')->toArray())
                                                        ->loadStateFromRelationshipsUsing(function (Forms\Components\Select $component, StudentMidwife $accountable, $state) {
                                                            if (filled($state)) {
                                                                return;
                                                            }

                                                            $component->state(
                                                                $accountable->studentMidwifeHospitals->pluck('hospital_id')->all()
                                                            );
                                                        })
                                                        ->saveRelationshipsUsing(function (StudentMidwife $accountable, ?array $state) {
                                                            if ($state === null) {
                                                                return;
                                                            }

                                                            if ($state !== []) {
                                                                $accountable->setStudentMidwifeHospitals($state);
                                                            }
                                                        })
                                                        ->preload(),
                                                ]),
                                        ];
                                    }),
                            ]),
                        Tabs\Tab::make('Interests')
                            ->schema([
                                Forms\Components\Grid::make(1)
                                    ->schema([
                                        Forms\Components\Select::make('userInterests')
                                            ->label('Interests')
                                            ->required()
                                            ->multiple()
                                            ->relationship('userInterests', 'interest_id')
                                            ->searchable()
                                            ->options(fn () => Interest::all()->pluck('name', 'id')->toArray())
                                            ->loadStateFromRelationshipsUsing(function (Forms\Components\Select $component, User $user, $state) {
                                                if (filled($state)) {
                                                    return;
                                                }

                                                $component->state(
                                                    $user->userInterests->pluck('interest_id')->all()
                                                );
                                            })
                                            ->saveRelationshipsUsing(function (User $user, ?array $state) {
                                                if ($state === null) {
                                                    return;
                                                }

                                                if ($state !== []) {
                                                    $user->setUserInterests($state);
                                                }
                                            })
                                            ->preload(),
                                    ]),
                            ]),
                    ])
                    ->activeTab(1)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        /** @var Admin $admin */
        $admin = auth()->user();

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withBlocked())
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->collection(MediaCollectionType::AVATAR)
                    ->circular()
                    ->conversion('thumb')
                    ->defaultImageUrl(url('/assets/img/default-profile.png')),
                TextColumn::make('full_name')
                    ->searchable(query: function (Builder $query, string $search) {
                        return $query->search($search);
                    })
                    ->label('Full name'),
                TextColumn::make('email')
                    ->searchable()
                    ->label('Email'),
                TextColumn::make('created_at')
                    ->date('d-M-Y')
                    ->label('Account Creation Date')
                    ->timezone($admin->timezone),
                TextColumn::make('onboarded_at')
                    ->date('d-M-Y')
                    ->label('Profile Completion Date')
                    ->timezone($admin->timezone),
                TextColumn::make('lastSentMessage.created_at')
                    ->date('d-M-Y')
                    ->label('Last Sent Message')
                    ->timezone($admin->timezone),
                TextColumn::make('lastReceivedMessage.created_at')
                    ->date('d-M-Y')
                    ->label('Last Received Message')
                    ->timezone($admin->timezone)
                    ->alignEnd()
                    ->action(
                        Tables\Actions\Action::make('view_last_received_message')
                            ->modal()
                            ->modalWidth('md')
                            ->modalContent(fn (User $record) => view('user-resource.last-received-chat', ['record' => $record]))
                            ->modalSubmitAction(false)
                    ),
                IconColumn::make('view_last_received_message')
                    ->getStateUsing(fn () => true)
                    ->icon(function (User $user): string {
                        if ($user->lastReceivedMessage) {
                            return 'heroicon-m-eye';
                        }

                        return '';
                    })
                    ->label('')
                    ->action(
                        Tables\Actions\Action::make('view_last_received_message')
                            ->modal()
                            ->modalWidth('md')
                            ->modalContent(fn (User $record) => view('user-resource.last-received-chat', ['record' => $record]))
                            ->modalSubmitAction(false)
                    ),
                TextColumn::make('accountable.acceptedMumPairRequests')
                    ->label('Paired Mum(s)')
                    ->formatStateUsing(function (User $user) {
                        if ($user->accountable->acceptedMumPairRequests->count() === 1) {
                            $mumPairRequest = $user->accountable->acceptedMumPairRequests->first();

                            return $mumPairRequest->mum->account->full_name;
                        }

                        if ($user->accountable->acceptedMumPairRequests->count() > 1) {
                            $mumPairRequest = $user->accountable->acceptedMumPairRequests->first();

                            return new HtmlString($mumPairRequest->mum->account->full_name.' and '.('<strong>'.($user->accountable->acceptedMumPairRequests->count() - 1).' more</strong>'));
                        }

                        return '';
                    })
                    ->action(
                        Tables\Actions\Action::make('view_paired_mums')
                            ->modal()
                            ->modalWidth('lg')
                            ->modalContent(fn (User $user) => view('user-resource.student-midwife.accepted-mum-pair-requests', ['user' => $user]))
                            ->modalSubmitAction(false)
                    ),
                TextColumn::make('blocked_at')
                    ->sortable()
                    ->label('Disabled')
                    ->date('d-M-Y')
                    ->timezone($admin->timezone),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('Disable')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->hidden(fn (User $user): bool => ($user->blocked_at ? true : false))
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->tokens()->delete();
                        $record->update(['blocked_at' => now()]);
                        $record->save();

                        Notification::make()
                            ->success()
                            ->title('User disabled')
                            ->body('The user has been disabled successfully.')
                            ->send();
                    }),
                Tables\Actions\Action::make('Enable')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')->hidden(fn (User $user): bool => ($user->blocked_at ? false : true))
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->update(['blocked_at' => null]);
                        $record->save();

                        Notification::make()
                            ->success()
                            ->title('User enabled')
                            ->body('The user has been enabled successfully.')
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->action(function (User $record) {
                        $record->delete();
                        $record->accountable()->delete();

                        Notification::make()
                            ->success()
                            ->title('User deleted')
                            ->body('The user has been deleted successfully.')
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->action(function (Collection $records) {
                            $records->each(function (User $record) {
                                $record->delete();
                                $record->accountable()->delete();
                            });

                            Notification::make()
                                ->success()
                                ->title('User(s) deleted')
                                ->body('The user(s) has been deleted successfully.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('onboarded_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('accountable_type', (new StudentMidwife)->getMorphClass());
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
            'index' => Pages\ListStudentMidwives::route('/'),
            'edit' => Pages\EditStudentMidwife::route('/{record}/edit'),
        ];
    }
}
