<x-filament-panels::page>
    <x-filament-panels::form wire:submit="updateProfile">
        {{ $this->editProfileForm }}

        <x-filament-panels::form.actions
            alignment="right"
            :actions="$this->getUpdateProfileFormActions()"
        />
    </x-filament-panels::form>

    <x-filament-panels::form wire:submit="updatePassword">
        {{ $this->editPasswordForm }}

        <x-filament-panels::form.actions
            alignment="right"
            :actions="$this->getUpdatePasswordFormActions()"
        />
    </x-filament-panels::form>

    @if($this->canManageAdmins())
        <x-filament::section id="manage-admins" aside>
            <x-slot name="heading">Manage Admins</x-slot>
            <x-slot name="description">Create or update admin accounts with their roles.</x-slot>

            @livewire('admin::list-admins')
        </x-filament::section>
    @endif
</x-filament-panels::page>
