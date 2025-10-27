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
            $table->unsignedBigInteger('mum_pregnancy_id')->nullable()->after('id');

            $table->foreign('mum_pregnancy_id')->references('id')->on('mum_pregnancies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mums', function (Blueprint $table) {
            $table->dropForeign(['mum_pregnancy_id']);
        });
    }
};
