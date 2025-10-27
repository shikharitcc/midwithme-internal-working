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
            $table->dropColumn('interests');
            $table->dropColumn('hospital');
        });

        Schema::table('mum_pregnancies', function (Blueprint $table) {
            $table->unsignedBigInteger('hospital_id')->nullable()->after('labor_due_date');

            $table->foreign('hospital_id')->references('id')->on('hospitals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mums', function (Blueprint $table) {
            $table->text('about')->nullable()->after('id');
            $table->json('interests')->nullable()->after('about');
        });

        Schema::table('mum_pregnancies', function (Blueprint $table) {
            $table->dropForeign(['hospital_id']);
            $table->dropColumn('hospital_id');
        });
    }
};
