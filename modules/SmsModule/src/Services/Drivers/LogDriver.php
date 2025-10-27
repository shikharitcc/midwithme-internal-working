<?php

namespace Appetiser\Sms\Services\Drivers;

use Appetiser\Sms\Contracts\SmsDriver;
use Appetiser\Sms\SmsMessage;

class LogDriver implements SmsDriver
{
    public function __construct()
    {
        //
    }

    public function send(string $phoneNumber, SmsMessage $message): void
    {
        app('log')
            ->debug(
                'SMS sent to '.$phoneNumber.' with message: '.$message->getBody()
            );
    }
}
