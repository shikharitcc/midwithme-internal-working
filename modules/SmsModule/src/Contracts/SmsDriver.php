<?php

namespace Appetiser\Sms\Contracts;

use Appetiser\Sms\SmsMessage;

interface SmsDriver
{
    /**
     * @throws \Appetiser\Sms\Exceptions\SmsSendingFailedException
     */
    public function send(string $phoneNumber, SmsMessage $message): void;
}
