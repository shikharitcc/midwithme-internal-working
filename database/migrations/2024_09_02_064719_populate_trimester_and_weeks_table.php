<?php

use App\Enums\PregnancyPeriodConstant;
use App\Models\Trimester;
use App\Models\Week;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::transaction(function () {
            $now = \Carbon\Carbon::now();
            Trimester::insert([
                [
                    'name' => 'Trimester 01',
                    'trimester_no' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Trimester 02',
                    'trimester_no' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Trimester 03',
                    'trimester_no' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);

            $trimesters = Trimester::all();

            for ($week = 1; $week <= PregnancyPeriodConstant::AVERAGE_PREGNANCY_PERIOD; $week++) {
                Week::create(
                    [
                        'name' => 'Week '.str_pad($week, 2, '0', STR_PAD_LEFT),
                        'week_no' => $week,
                        'trimester_id' => $week < 13 ? $trimesters[0]->id : ($week < 28 ? $trimesters[1]->id : $trimesters[2]->id),
                    ]
                );
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
