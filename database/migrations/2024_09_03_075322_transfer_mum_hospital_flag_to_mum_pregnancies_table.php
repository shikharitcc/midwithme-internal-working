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
        Schema::table('mums', function (Blueprint $table) {
            $table->dropColumn('has_birthing_hospital');
            $table->dropColumn('home_birth');
        });

        Schema::table('mum_pregnancies', function (Blueprint $table) {
            $table->renameColumn('hospital_id', 'birth_hospital_id');
            $table->unsignedBigInteger('home_birth_affiliated_hospital_id')->nullable()->after('hospital_id');
            $table->boolean('is_home_birth')->nullable()->after('home_birth_affiliated_hospital_id');
            $table->boolean('dont_know_home_birth_affiliated_hospital')->nullable()->after('is_home_birth');

            $table->foreign('home_birth_affiliated_hospital_id')->references('id')->on('hospitals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mums', function (Blueprint $table) {
            $table->boolean('has_birthing_hospital')->nullable();
            $table->boolean('home_birth')->nullable();
        });

        Schema::table('mum_pregnancies', function (Blueprint $table) {
            $table->renameColumn('birth_hospital_id', 'hospital_id');
            $table->dropColumn('is_home_birth');
            $table->dropColumn('dont_know_home_birth_affiliated_hospital');

            $table->dropForeign(['home_birth_affiliated_hospital_id']);
            $table->dropColumn('home_birth_affiliated_hospital_id');
        });
    }
};
