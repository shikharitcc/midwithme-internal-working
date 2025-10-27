<?php

namespace Database\Seeders;

use Appetiser\Auth\Models\User;
use Illuminate\Database\Seeder;

class FlagDummyAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $emails = $this->emails();
        User::whereIn('email', $emails)->update(['is_dummy' => true]);

    }

    private function emails()
    {
        return [
            'mum+nsw@midwithme.com.au',
            'mum+vic@midwithme.com.au',
            'mum+qld@midwithme.com.au',
            'mum+wa@midwithme.com.au',
            'mum+sa@midwithme.com.au',
            'mum+tas@midwithme.com.au',
            'mum+nt@midwithme.com.au',
            'mum+act@midwithme.com.au',
            'smw+nsw@midwithme.com.au',
            'smw+vic@midwithme.com.au',
            'smw+qld@midwithme.com.au',
            'smw+wa@midwithme.com.au',
            'smw+sa@midwithme.com.au',
            'smw+tas@midwithme.com.au',
            'smw+nt@midwithme.com.au',
            'smw+act@midwithme.com.au',
        ];
    }
}
