<?php

use App\Models\WhitelistEmail;
use Appetiser\Auth\Models\User;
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
        Schema::table('whitelist_emails', function (Blueprint $table) {
            $table->timestamp('blocked_at')->nullable();
        });

        $whitelistedEmails = WhitelistEmail::whereNotIn('email', $this->exemptedEmails())->get();

        $whitelistedEmails->each(function (WhitelistEmail $whitelistedEmail) {
            $whitelistedEmail->update(([
                'blocked_at' => now(),
            ]));

            /** @var User $user */
            $user = $whitelistedEmail->user;

            if ($user) {
                $user->tokens()->delete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whitelist_emails', function (Blueprint $table) {
            $table->dropColumn('blocked_at');
        });
    }

    private function exemptedEmails(): array
    {
        return [
            'ellaattia@icloud.com',
            'shantelleldawe@hotmail.com',
            'karlanorth03@gmail.com',
            'trish.gocon97@gmail.com',
            'tamsynecurran@gmail.com',
            'heidicowdery8@gmail.com',
            'annagawnee.e@gmail.com',

            'dominique.adamidis@gmail.com',
            'ejcleeland@hotmail.com',
            'esmemegan1@gmail.com',
            'ella.gifkins@hotmail.com',
            'jaydegardiner@outlook.com',
            'skylerryan@hotmail.com',
            'kasey.belmore1@gmail.com',
            'ibecaroline@gmail.com',
        ];
    }
};
