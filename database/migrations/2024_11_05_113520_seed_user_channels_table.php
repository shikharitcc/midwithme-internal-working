<?php

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Member;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $members = Member::query()
            ->select('model_id', 'model_type', DB::raw('COUNT(*)'))
            ->with('model')
            ->groupBy(['model_id', 'model_type'])
            ->get();

        foreach ($members as $member) {
            /** @var User $memberUser */
            $memberUser = $member->model;
            $memberUser->setUserChannel();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
