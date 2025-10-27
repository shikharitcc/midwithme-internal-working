<?php

namespace App\Console\Commands;

use App\Actions\CreateHospitalFromApi;
use App\Services\AIHWService;
use Illuminate\Console\Command;

class GetHospitalsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:get-hospitals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get hospital data from AIHW API - https://myhospitalsapi.aihw.gov.au/index.html';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiHospitals = (new AIHWService)->getHospitals();

        foreach ($apiHospitals as $apiHospital) {
            (new CreateHospitalFromApi)->execute($apiHospital);
        }
    }
}
