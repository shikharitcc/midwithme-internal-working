<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mum_pregnancies', function (Blueprint $table) {
            $table->boolean('dont_know_birth_hospital')->nullable()->after('birth_hospital_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mum_pregnancies', function (Blueprint $table) {
            $table->dropColumn('dont_know_birth_hospital');
        });
    }
};
