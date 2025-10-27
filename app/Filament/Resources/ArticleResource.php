<?php

namespace App\Filament\Resources;

use App\Enums\UserType;
use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use App\Models\ArticleCategory;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Manage Resource';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema(components: [
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255),
                RichEditor::make('description')
                    ->label('Description'),

                TextInput::make('link')
                    ->nullable()
                    ->default('')
                    ->label('Link')
                    ->rules(['regex:/^https?:\/\//i'])
                    ->helperText('Must start with http:// or https://'),

                Select::make('access_level')
                    ->label('Access Level')
                    ->options([
                        'free' => 'Free',
                        'premium' => 'Premium',
                    ])
                    ->required(),

                SpatieMediaLibraryFileUpload::make('thumbnail')
                    ->acceptedFileTypes(['image/*'])
                    ->label('Article Thumbnail')
                    ->collection('article_thumbnail')
                    ->visibility('private')
                    ->conversionsDisk('s3')
                    ->columnSpanFull()
                    ->maxSize(20480)
                    ->required()
                    ->disk('s3')
                    ->imageEditor()
                    ->alignCenter(),

                Select::make('article_category_id')
                    ->label('Select Category')
                    ->options(ArticleCategory::pluck('name', 'id')->toArray())
                    ->placeholder('Select a category'),
                Select::make('user_type')
                    ->label('User Type')
                    ->required()
                    ->options([
                        UserType::MUM => 'Mum',
                        UserType::STUDENT_MIDWIFE => 'Student Midwife',
                    ])
                    ->required(),
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->limit(50)
                    ->formatStateUsing(fn (string $state): string => html_entity_decode(strip_tags($state))),

                TextColumn::make('category.name')
                    ->label('Category name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('link')
                    ->label('Link')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user_type')
                    ->label('User Type')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        UserType::MUM => 'Mum',
                        UserType::STUDENT_MIDWIFE => 'Student Midwife',
                        default => '-',
                    })
                    ->colors([
                                        'info' => 'mum',
                                        'primary' => 'student_midwife',
                                    ]),

                TextColumn::make('access_level')
                    ->label('Access Level')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'free' => 'Free',
                        'premium' => 'Premium',
                        default => '-',
                    })
                    ->colors([
                                        'gray' => 'free',
                                        'info' => 'premium',
                                    ])
                    ->searchable()
                    ->sortable(),

                SpatieMediaLibraryImageColumn::make('thumbnail')
                    ->defaultImageUrl(url('/assets/img/default-profile.png'))
                    ->visibility('private')
                    ->collection('article_thumbnail')
                    ->disk('s3'),
            ])
            ->actions([
                                Tables\Actions\ViewAction::make(),
                                Tables\Actions\EditAction::make()->modal(),
                                Tables\Actions\DeleteAction::make(),
                                Tables\Actions\RestoreAction::make(),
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
            'index' => Pages\ListArticle::route('/'),
        ];
    }
}
