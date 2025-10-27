<?php

namespace Appetiser\AppSettings\Filament\Support;

use Filament\Pages\Concerns\HasUnsavedDataChangesAlert;
use Filament\Pages\SettingsPage as FilementSettingsPage;

/**
 * Spatie currently does not support `HasUnsavedDataChangesAlert` on the settings page as of now (03-08-24).
 *
 * Created a pull request waiting to for the next release.
 *
 * @link https://github.com/filamentphp/filament/pull/11763
 */
class SettingsPage extends FilementSettingsPage
{
    use HasUnsavedDataChangesAlert;

    protected static string $view = 'app-settings::filament.pages.settings';

    public function save(): void
    {
        parent::save();

        $this->rememberData();
    }
}
