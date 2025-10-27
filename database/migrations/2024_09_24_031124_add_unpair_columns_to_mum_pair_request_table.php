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
            $table->string('unpaired_by_type')->after('accepted_at')->nullable();
            $table->unsignedBigInteger('unpaired_by_id')->after('unpaired_by_type')->nullable();
            $table->timestamp('unpaired_at')->after('unpaired_by_id')->nullable();

            $table->index(['unpaired_by_type', 'unpaired_by_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mum_pair_requests', function (Blueprint $table) {
            $table->dropMorphs('unpaired_by');
            $table->dropColumn('unpaired_at');
        });
    }
};
