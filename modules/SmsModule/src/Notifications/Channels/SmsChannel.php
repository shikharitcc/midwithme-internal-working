<?php

namespace Appetiser\Sms\Notifications\Channels;

use Appetiser\Sms\Facades\Sms;
use Appetiser\Sms\SmsMessage;
use Illuminate\Notifications\Notification;
use InvalidArgumentException;

class SmsChannel
{
    public function send(mixed $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toSms')) {
            throw new InvalidArgumentException('Notification must have a toSms method');
        }

        $message = $notification->toSms($notifiable);
        if (! ($message instanceof SmsMessage)) {
            throw new InvalidArgumentException('toSms method must return an instance of '.SmsMessage::class);
        }

        $phoneNumber = $notifiable->routeNotificationFor('sms') ?: $notifiable->routeNotificationFor(SmsChannel::class);
        if (! $phoneNumber) {
            throw new InvalidArgumentException('Notification recipient must have a phone number');
        }

        Sms::send($phoneNumber, $message);
    }
}
