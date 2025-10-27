<?php

use App\Models\Trimester;
use App\Models\Week;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $week = Week::where('week_no', 41)->first();
        if (! $week) {
            $trimester = Trimester::where('trimester_no', 3)->first();
            Week::create(['name' => 'Week 41', 'week_no' => 41, 'trimester_id' => $trimester->id]);
            Week::create(['name' => 'Week 42', 'week_no' => 42, 'trimester_id' => $trimester->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
