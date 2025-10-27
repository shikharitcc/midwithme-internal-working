<?php

use App\Enums\PairRequestStatus;
use App\Enums\PairRequestType;
use App\Events\PairRequestSent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mum_pair_requests', function (Blueprint $table) {
            $table->string('status')->after('student_midwife_id');
            $table->string('last_status_at')->after('status');
        });

         DB::transaction(function () {
            DB::table('mum_pair_requests')
            ->select(['id', 'accepted_at', 'declined_at', 'unpaired_at', 'auto_cancelled_at', 'created_at'])
            ->orderBy('id')
            ->chunk(500, function ($requests) {
                foreach ($requests as $request) {
                    $timestamps = collect([
                        PairRequestStatus::PAIRED => $request->accepted_at,
                        PairRequestStatus::REJECTED => $request->declined_at,
                        PairRequestStatus::UNPAIRED => $request->unpaired_at,
                        PairRequestStatus::CANCELLED => $request->auto_cancelled_at,
                    ])->filter();

                    $status = $timestamps->isEmpty()
                        ? PairRequestStatus::WAITING
                        : $timestamps->sortDesc()->keys()->first();

                    DB::table('mum_pair_requests')
                        ->where('id', $request->id)
                        ->update([
                            'status' => $status,
                            'last_status_at' => $timestamps->sortDesc()->first() ?? $request->created_at,
                        ]);
                }
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mum_pair_requests', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('last_status_at');
        });
    }
};
