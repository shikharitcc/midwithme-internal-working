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
        Schema::table('mum_checklists', function (Blueprint $table) {
            $table->dropColumn('done');
            $table->timestamp('done_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mum_checklists', function (Blueprint $table) {
            $table->dropColumn('done_at');
            $table->boolean('done')->default(false);
        });
    }
};
