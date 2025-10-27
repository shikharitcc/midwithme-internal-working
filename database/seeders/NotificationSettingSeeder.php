<?php

namespace Database\Seeders;

use App\Enums\NotificationSettingCode;
use App\Enums\UserType;
use App\Models\NotificationSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->notificationSettings() as $notificationSetting) {
            NotificationSetting::firstOrCreate([
                'code' => $notificationSetting->code,
                'type' => $notificationSetting->type
            ], [
                'name' => $notificationSetting->name,
            ]);
        }
    }

    private function notificationSettings(): array
    {
        return [
            (object) [
                'name' => 'New messages from new connections',
                'code' => NotificationSettingCode::MUM_NEW_MESSAGES_FROM_NEW_CONNECTIONS,
                'type' => UserType::MUM,
            ],
            (object) [
                'name' => 'New messages from from existing connections',
                'code' => NotificationSettingCode::MUM_NEW_MESSAGES_FROM_EXISTING_CONNECTIONS,
                'type' => UserType::MUM,
            ],
            (object) [
                'name' => 'Pair request updates',
                'code' => NotificationSettingCode::MUM_PAIR_REQUEST_UPDATES,
                'type' => UserType::MUM,
            ],
            (object) [
                'name' => 'Connection requests from mums-to-be',
                'code' => NotificationSettingCode::STUDENT_MIDWIFE_CONNECTION_REQUESTS_FROM_MUMS_TO_BE,
                'type' => UserType::STUDENT_MIDWIFE,
            ],
            (object) [
                'name' => 'Replies from existing connections',
                'code' => NotificationSettingCode::STUDENT_MIDWIFE_REPLIES_FROM_EXISTING_CONNECTIONS,
                'type' => UserType::STUDENT_MIDWIFE,
            ],
            (object) [
                'name' => 'Pair requests',
                'code' => NotificationSettingCode::STUDENT_MIDWIFE_PAIR_REQUESTS,
                'type' => UserType::STUDENT_MIDWIFE,
            ],
            (object) [
                'name' => 'Paired mums-to-be pregnancy checklist updates',
                'code' => NotificationSettingCode::STUDENT_MIDWIFE_PAIRED_MUMS_TO_BE_PREGNANCY_CHECKLIST_UPDATES,
                'type' => UserType::STUDENT_MIDWIFE,
            ]
        ];
    }
}
