<?php

namespace App\Providers;

use App\Events\AddChecklistToUserEvent;
use App\Events\ChatAccepted;
use App\Events\ChecklistShared;
use App\Events\DeleteChecklistToUserEvent;
use App\Events\FirstMessageSent;
use App\Events\LogActivity;
use App\Events\MumPairRequestAccepted;
use App\Events\MumPairRequestCancelled;
use App\Events\MumPairRequestDeclined;
use App\Events\MumPairRequestUnpaired;
use App\Events\NewMessageToMum;
use App\Events\NewMessageToStudentMidwife;
use App\Events\NotificationCreated;
use App\Events\NotificationHidden;
use App\Events\PairRequestSent;
use App\Events\PairRequestUpdated;
use App\Events\ReadAllNotification;
use App\Events\ReleaseSubscriptionSchedule;
use App\Events\SetNotificationSettings;
use App\Events\SubscribeReminderEvent;
use App\Listeners\AddChecklistToUserListener;
use App\Listeners\BroadcastAcceptedMumPairRequest;
use App\Listeners\BroadcastCancelledPairRequest;
use App\Listeners\BroadcastChecklistShared;
use App\Listeners\BroadcastDeclinedMumPairRequest;
use App\Listeners\BroadcastHiddenNotificationToUserChannel;
use App\Listeners\BroadcastMessageRequest;
use App\Listeners\BroadcastNotificationToChannel;
use App\Listeners\BroadcastPairRequestToChannel;
use App\Listeners\BroadcastPairRequestUpdated;
use App\Listeners\BroadcastReadAllNotifications;
use App\Listeners\BroadcastRequestToPairToStudentMidwife;
use App\Listeners\BroadcastUnpairedMumPairRequest;
use App\Listeners\DeleteChecklistToUserListener;
use App\Listeners\LogActivityListener;
use App\Listeners\ReleaseSubscriptionScheduleListener;
use App\Listeners\SendAwaitingResponseChatAlertToMum;
use App\Listeners\SendCanNowChatAlertToStudentMidwife;
use App\Listeners\SendCongratsAlert;
use App\Listeners\SendDeclinedAlert;
use App\Listeners\SendNewMessageNotificationToMum;
use App\Listeners\SendNewMessageNotificationToStudentMidwife;
use App\Listeners\SendPairRequestAlertToMum;
use App\Listeners\SendRepliedConnectionRequestToMum;
use App\Listeners\SendRequestToChatNotification;
use App\Listeners\SendSubscriptionNotification;
use App\Listeners\SendUnpairedAlert;
use App\Listeners\SetMessagesToHidden;
use App\Listeners\SetNotificationSettingsListener;
use App\Listeners\SetNotificationsToHidden;
use App\Listeners\SubscribeReminderListener;
use Appetiser\Payment\Listeners\StripeEventListener;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Laravel\Cashier\Events\WebhookReceived;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        LogActivity::class => [
            LogActivityListener::class,
        ],
        AddChecklistToUserEvent::class => [
            AddChecklistToUserListener::class,
        ],
        DeleteChecklistToUserEvent::class => [
            DeleteChecklistToUserListener::class,
        ],
        FirstMessageSent::class => [
            BroadcastMessageRequest::class,
            SendAwaitingResponseChatAlertToMum::class,
            SendRequestToChatNotification::class,
            SendSubscriptionNotification::class,
        ],
        PairRequestSent::class => [
            SendPairRequestAlertToMum::class,
            BroadcastRequestToPairToStudentMidwife::class,
            BroadcastPairRequestToChannel::class,
        ],
        ChatAccepted::class => [
            SendCanNowChatAlertToStudentMidwife::class,
            SendRepliedConnectionRequestToMum::class,
        ],
        MumPairRequestCancelled::class => [
            BroadcastCancelledPairRequest::class,
        ],
        MumPairRequestAccepted::class => [
            SendCongratsAlert::class,
            BroadcastAcceptedMumPairRequest::class,
        ],
        MumPairRequestUnpaired::class => [
            SendUnpairedAlert::class,
            BroadcastUnpairedMumPairRequest::class,
        ],
        MumPairRequestDeclined::class => [
            SendDeclinedAlert::class,
            BroadcastDeclinedMumPairRequest::class,
            SetMessagesToHidden::class,
            SetNotificationsToHidden::class,
        ],
        NotificationCreated::class => [
            BroadcastNotificationToChannel::class,
        ],
        NotificationHidden::class => [
            BroadcastHiddenNotificationToUserChannel::class,
        ],
        ReadAllNotification::class => [
            BroadcastReadAllNotifications::class,
        ],
        PairRequestUpdated::class => [
            BroadcastPairRequestUpdated::class,
        ],
        ChecklistShared::class => [
            BroadcastChecklistShared::class,
        ],
        WebhookReceived::class => [
            StripeEventListener::class,
        ],
        SubscribeReminderEvent::class => [
            SubscribeReminderListener::class,
        ],
        ReleaseSubscriptionSchedule::class => [
            ReleaseSubscriptionScheduleListener::class,
        ],
        SetNotificationSettings::class => [
            SetNotificationSettingsListener::class,
        ],
        NewMessageToMum::class => [
            SendNewMessageNotificationToMum::class,
        ],
        NewMessageToStudentMidwife::class => [
            SendNewMessageNotificationToStudentMidwife::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
