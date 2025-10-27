<?php

namespace App\Filament\Resources\HospitalResource\Pages;

use App\Actions\CreateHospitalFromApi;
use App\Filament\Resources\HospitalResource;
use App\Models\Hospital;
use App\Services\AIHWService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\HtmlString;

class ListHospitals extends ListRecords
{
    protected static string $resource = HospitalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('get-hospitals')
                ->label(fn () => new HtmlString('Fetch hospitals from <a href="https://myhospitalsapi.aihw.gov.au/index.html" target="_blank"><strong>AIHW</strong></a> API'))
                ->icon('heroicon-o-cloud-arrow-down')
                ->action(function () {

                    $newHospitalCount = $this->fetchNewHospitals();

                    Notification::make()
                        ->title("{$newHospitalCount} new hospitals created.")
                        ->success()
                        ->send();
                }),
        ];
    }

    private function fetchNewHospitals()
    {
        $apiHospitals = (new AIHWService)->getHospitals();

        $newHospitalCount = 0;

        foreach ($apiHospitals as $apiHospital) {
            $existingHospital = Hospital::where('name', $apiHospital['reporting_unit_name'])->first();
            if (! $existingHospital) {
                $newHospitalCount++;

                (new CreateHospitalFromApi)->execute($apiHospital);
            }
        }

        return $newHospitalCount;
    }
}
