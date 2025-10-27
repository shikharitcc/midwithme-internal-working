<?php

namespace App\Filament\Clusters\Users\Resources\StudentMidwifeResource\Pages;

use App\Filament\Clusters\Users\Resources\StudentMidwifeResource;
use Appetiser\AppSettings\Settings\SubscriptionSettings;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListStudentMidwives extends ListRecords
{
    protected static string $resource = StudentMidwifeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('bypass-subscription')
                ->label('Subscription Settings')
                ->icon('heroicon-o-cog')
                ->modal()
                ->modalWidth('lg')
                ->modalSubmitActionLabel('Submit')
                ->modalCancelActionLabel('Cancel')
                ->form([
                    Checkbox::make('is_bypass_enabled')
                        ->label('Bypass subscription to student midwives')
                        ->formatStateUsing(function() {
                            return (new SubscriptionSettings())->is_bypass_enabled;
                        })
                ])
                ->action(function (array $data) {
                    $subscriptionSetting = new SubscriptionSettings;
                    $subscriptionSetting->is_bypass_enabled = $data['is_bypass_enabled'];
                    $subscriptionSetting->save();

                    Notification::make()
                        ->title("Subscription setting updated")
                        ->success()
                        ->send();
                }),
        ];
    }
}
