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
        Schema::table('student_midwives', function (Blueprint $table) {
            $table->boolean('has_onboarding_avatar')->default(false)->after('about');
            $table->boolean('has_onboarding_personal_details')->default(false)->after('has_onboarding_avatar');
            $table->boolean('has_onboarding_hospital_and_location')->default(false)->after('has_onboarding_personal_details');
            $table->boolean('has_onboarding_about')->default(false)->after('has_onboarding_hospital_and_location');
            $table->boolean('has_onboarding_interests')->default(false)->after('has_onboarding_about');
            $table->boolean('has_onboarding_subscription')->default(false)->after('has_onboarding_interests');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_midwives', function (Blueprint $table) {
            $table->dropColumn('has_onboarding_avatar');
            $table->dropColumn('has_onboarding_personal_details');
            $table->dropColumn('has_onboarding_hospital_and_location');
            $table->dropColumn('has_onboarding_about');
            $table->dropColumn('has_onboarding_interests');
            $table->dropColumn('has_onboarding_subscription');
        });
    }
};
