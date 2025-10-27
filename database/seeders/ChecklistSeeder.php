<?php

namespace Database\Seeders;

use App\Models\Week;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChecklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $weeks = Week::all();
            foreach ($weeks as $week) {
                if ($week->week_no == 1 || $week->week_no == 2 || $week->week_no == 3) {
                    continue;
                }
                for ($i = 0; $i < 6; $i++) {
                    $week->checklists()->create([
                        'to_do' => $week->name.' todo '.($i + 1),
                    ]);
                }
            }
        });
    }
}
