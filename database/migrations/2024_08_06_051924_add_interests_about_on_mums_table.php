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
            $table->text('about')->nullable()->after('id');
            $table->json('interests')->nullable()->after('about');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mums', function (Blueprint $table) {
            $table->dropColumn('about');
            $table->dropColumn('interests');
        });
    }
};
