<?php

namespace App\Jobs;

use App\Enums\UserType;
use Appetiser\AppSettings\Settings\SubscriptionSettings;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSubscribeReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $isBypassSubscriptionEnabled = (new SubscriptionSettings())->is_bypass_enabled;

        if ($isBypassSubscriptionEnabled) {
            return;
        }

        Channel::query()
            ->whereDate('subscribe_reminder_last_sent_at', '<', now())
            ->with(['members' => function ($query) {
                $query->whereHas('model', function ($query) {
                    $query->where('accountable_type', UserType::STUDENT_MIDWIFE);
                });
            }])
            ->hasNoActiveSubscriptionByStudentMidwifeMember()
            ->hasUnreadCountByStudentMidwifeMember()
            ->chunk(10, function ($channels) {
                foreach ($channels as $channel) {
                    $studentMidwifeMember = $channel->members->first();

                    /** @var User $studentMidwifeUser */
                    $studentMidwifeUser = $studentMidwifeMember->model;

                    $studentMidwifeUser->sendSubscribeReminderNotification($channel);
                }
            });

    }
}
