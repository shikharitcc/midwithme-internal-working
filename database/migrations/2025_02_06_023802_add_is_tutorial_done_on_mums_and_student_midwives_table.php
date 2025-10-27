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
            $table->boolean('is_tutorial_navigation_done')->default(false);
        });

        Schema::table('student_midwives', function (Blueprint $table) {
            $table->boolean('is_tutorial_navigation_done')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mums', function (Blueprint $table) {
            $table->dropColumn('is_tutorial_navigation_done');
        });

        Schema::table('student_midwives', function (Blueprint $table) {
            $table->dropColumn('is_tutorial_navigation_done');
        });
    }
};
