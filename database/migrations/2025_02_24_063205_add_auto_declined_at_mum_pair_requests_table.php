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
        Schema::table('mum_pair_requests', function (Blueprint $table) {
            $table->timestamp('auto_cancelled_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mum_pair_requests', function (Blueprint $table) {
            $table->dropColumn('auto_cancelled_at');
        });
    }
};
