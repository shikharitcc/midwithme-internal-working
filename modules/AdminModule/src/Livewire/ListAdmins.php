<?php

namespace Appetiser\Admin\Livewire;

use Appetiser\Admin\Filament\Tables\ListAdminTable;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ListAdmins extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return ListAdminTable::get($table);
    }

    public function render(): View
    {
        return view('admin::livewire.list-admins');
    }
}
