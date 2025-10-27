<?php

namespace App\Actions;

use App\Models\Hospital;

class CreateHospitalFromApi
{
    public function execute(array $apiHospital): Hospital
    {
        return Hospital::updateOrCreate([
            'name' => $apiHospital['reporting_unit_name'],
        ], [
            'unit_code' => $apiHospital['reporting_unit_code'],
            'latitude' => $apiHospital['latitude'],
            'longitude' => $apiHospital['longitude'],
        ]);
    }
}
