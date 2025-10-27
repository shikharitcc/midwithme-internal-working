<?php

namespace Database\Seeders;

use App\Models\VerificationCodeBypasser;
use Illuminate\Database\Seeder;

class VerificationCodeBypasserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $emails = $this->emails();

        foreach ($emails as $email) {
            VerificationCodeBypasser::updateOrCreate([
                'email' => $email,
            ]);
        }
    }

    private function emails(): array
    {
        return [
            'justin.sumaya@appetiser.com.au',
            'darrel.guevara@appetiser.com.au',
            'arahleen.pornela@appetiser.com.au',
            'henry.priego@appetiser.com.au',
            'jofeean.ogario@appetiser.com.au',
            'michael.lupos@appetiser.com.au',
            'orly.yanson@appetiser.com.au',
        ];
    }
}
