<?php

use Database\Seeders\WhitelistEmailSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Artisan::call('db:seed', [
            '--class' => WhitelistEmailSeeder::class,
            '--force' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('whitelist_emails')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
