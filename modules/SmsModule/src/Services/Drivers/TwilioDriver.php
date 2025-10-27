<?php

namespace Appetiser\Sms\Services\Drivers;

use Appetiser\Sms\Contracts\SmsDriver;
use Appetiser\Sms\Exceptions\SmsSendingFailedException;
use Appetiser\Sms\SmsMessage;
use Twilio\Exceptions\TwilioException;
use Twilio\Rest\Client;

class TwilioDriver implements SmsDriver
{
    public function __construct(
        private readonly string $sid,
        private readonly string $token,
        private readonly string $fromNumber
    ) {
        //
    }

    public function send(string $phoneNumber, SmsMessage $message): void
    {
        $twilio = new Client($this->sid, $this->token);

        try {
            $twilio->messages
                ->create(
                    $phoneNumber,
                    [
                        'body' => $message->getBody(),
                        'from' => $this->fromNumber,
                    ]
                );
        } catch (TwilioException $e) {
            throw new SmsSendingFailedException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
