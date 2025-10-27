<?php

namespace Appetiser\Admin\Filament\Pages;

use Appetiser\Admin\Enums\AdminRole;
use Appetiser\Admin\Filament\Forms\AdminPasswordForm;
use Appetiser\Admin\Filament\Forms\AdminProfileForm;
use Appetiser\Admin\Models\Admin;
use Filament\Facades\Filament;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\EditProfile;
use Filament\Pages\Concerns\CanUseDatabaseTransactions;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * @method Admin getUser()
 */
class AdminProfile extends EditProfile implements HasForms
{
    use CanUseDatabaseTransactions, InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'admin::filament.pages.edit-profile';

    protected static bool $shouldRegisterNavigation = false;

    protected ?string $heading = 'Profile';

    public ?array $adminProfileData = [];

    public ?array $adminPasswordData = [];

    public ?array $adminsData = [];

    public function mount(): void
    {
        $this->fillForms();
    }

    public static function getLabel(): string
    {
        return (new self)->getUser()->name;
    }

    public function canManageAdmins(): bool
    {
        return $this->getUser()->hasAnyRole(AdminRole::SUPER_ADMIN);
    }

    public function getAdmins()
    {
        $admins = Admin::select(['id', 'name'])
            ->whereNot('id', $this->getUser()->id)
            ->get();

        return $admins;
    }

    protected function fillForms(): void
    {
        $data = $this->getUser()->attributesToArray();

        $this->editProfileForm->fill($data);
        $this->editPasswordForm->fill();
    }

    protected function getForms(): array
    {
        return [
            'editProfileForm',
            'editPasswordForm',
        ];
    }

    public function editProfileForm(Form $form): Form
    {
        return $form
            ->schema(AdminProfileForm::get())
            ->model($this->getUser())
            ->statePath('adminProfileData');
    }

    public function editPasswordForm(Form $form): Form
    {
        return $form
            ->schema(AdminPasswordForm::get())
            ->model($this->getUser())
            ->statePath('adminPasswordData');
    }

    protected function getUpdateProfileFormActions(): array
    {
        return [
            Action::make('updateAdminProfileAction')
                ->label('Save Changes')
                ->submit('updateProfile'),
        ];
    }

    protected function getUpdatePasswordFormActions(): array
    {
        return [
            Action::make('updateAdminPasswordAction')
                ->label('Save Changes')
                ->submit('updatePassword'),
        ];
    }

    public function updateProfile(): void
    {
        try {
            $this->beginDatabaseTransaction();

            $this->callHook('beforeValidate');

            $data = $this->editProfileForm->getState();

            $this->callHook('afterValidate');

            $data = $this->mutateFormDataBeforeSave($data);

            $this->callHook('beforeSave');

            $this->handleRecordUpdate($this->getUser(), $data);

            $this->callHook('afterSave');

            $this->commitDatabaseTransaction();
        } catch (Halt $exception) {
            $exception->shouldRollbackDatabaseTransaction() ?
                $this->rollBackDatabaseTransaction() :
                $this->commitDatabaseTransaction();

            return;
        } catch (Throwable $exception) {
            $this->rollBackDatabaseTransaction();

            throw $exception;
        }

        $this->sendSuccessNotification();
    }

    public function updatePassword(): void
    {
        try {
            $this->beginDatabaseTransaction();

            $this->callHook('beforeValidate');

            $data = $this->editPasswordForm->getState();

            $this->callHook('afterValidate');

            $data = $this->mutateFormDataBeforeSave($data);

            $this->callHook('beforeSave');

            $this->handleRecordUpdate($this->getUser(), [
                'password' => $data['password'],
            ]);

            $this->callHook('afterSave');

            $this->commitDatabaseTransaction();
        } catch (Halt $exception) {
            $exception->shouldRollbackDatabaseTransaction() ?
                $this->rollBackDatabaseTransaction() :
                $this->commitDatabaseTransaction();

            return;
        } catch (Throwable $exception) {
            $this->rollBackDatabaseTransaction();

            throw $exception;
        }

        $this->updateCurrentSession($data);

        $this->editPasswordForm->fill();

        $this->sendSuccessNotification();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        return $record;
    }

    protected function updateCurrentSession($data)
    {
        if (request()->hasSession() && array_key_exists('password', $data)) {
            request()->session()->put([
                'password_hash_'.Filament::getAuthGuard() => $data['password'],
            ]);
        }
    }

    private function sendSuccessNotification(): void
    {
        Notification::make()
            ->success()
            ->title(__('admin::filament.saved_successfully'))
            ->send();
    }
}
