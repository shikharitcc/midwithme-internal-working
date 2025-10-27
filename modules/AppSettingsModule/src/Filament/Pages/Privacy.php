<?php

namespace Appetiser\AppSettings\Filament\Pages;

use Appetiser\AppSettings\Filament\Support\SettingsPage;
use Appetiser\AppSettings\Settings\PageSettings;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Support\Enums\Alignment;

class Privacy extends SettingsPage
{
    public static string|Alignment $formActionsAlignment = Alignment::End;

    protected static ?string $title = 'Privacy Policy';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Privacy Policy';

    protected static string $settings = PageSettings::class;

    protected static ?string $navigationGroup = 'Settings';

    public static bool $formActionsAreSticky = true;

    protected ?bool $hasUnsavedDataChangesAlert = true;

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                RichEditor::make('privacy')
                    ->hiddenLabel(true)
                    ->required(),
            ])
            ->columns(1);
    }

    public function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label('Save Changes')
            ->submit('save')
            ->keyBindings(['mod+s']);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->keyBindings(['mod+s'])
                ->label('Save Changes')
                ->action('save'),
        ];
    }
}
