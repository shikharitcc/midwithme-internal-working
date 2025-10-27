<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIHWService
{
    private string $apiUrl = 'https://myhospitalsapi.aihw.gov.au/api/v1';

    public function getHospitals(): array
    {
        $response = Http::acceptJson()->get("{$this->apiUrl}/reporting-units");

        $response = json_decode($response->body(), true);

        if (isset($response['result'])) {
            return $response['result'];
        }

        return [];
    }
}
