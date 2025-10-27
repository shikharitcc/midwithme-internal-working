<?php

namespace Database\Seeders;

use App\Events\SetNotificationSettings;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserNotificationSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()
            ->whereNotNull('accountable_type')
            ->chunk(100, function ($users) {
                foreach ($users as $user) {
                    event(new SetNotificationSettings($user));   
                }
            });
    }
}
