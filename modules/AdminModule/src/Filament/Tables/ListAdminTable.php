<?php

namespace Appetiser\Admin\Filament\Tables;

use Appetiser\Admin\Filament\Forms\AdminPasswordForm;
use Appetiser\Admin\Filament\Forms\AdminProfileForm;
use Appetiser\Admin\Models\Admin;
use Filament\Facades\Filament;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class ListAdminTable
{
    public function getAuthUser(): Authenticatable|Model
    {
        return Filament::getCurrentPanel()->auth()->user();
    }

    public static function get(Table $table): Table
    {
        $auth = (new self)->getAuthUser();

        return $table
            ->query(Admin::query()->whereNot('id', $auth->id))
            ->columns([
                TextColumn::make('name')
                    ->description(fn (Model $record) => new HtmlString("<u>$record->email</u>")),
                TextColumn::make('roles.name')
                    ->formatStateUsing(static function (string $state) {
                        return str($state)->replace('_', ' ')->title();
                    }),
            ])
            ->headerActions([
                CreateAction::make()
                    ->model(Admin::class)
                    ->label('New Admin')
                    ->form([
                        AdminProfileForm::create(),
                        AdminPasswordForm::create(),
                    ])
                    ->modalWidth('2xl')
                    ->modalHeading('Create Admin'),
            ])
            ->actions([
                EditAction::make()
                    ->form([AdminProfileForm::create()])
                    ->modalWidth('2xl')
                    ->modalHeading('Update Admin'),
                DeleteAction::make(),
            ])
            ->bulkActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ])
            ->paginated(false);
    }
}
