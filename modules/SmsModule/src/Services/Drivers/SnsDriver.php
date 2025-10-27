<?php

namespace Appetiser\Sms\Services\Drivers;

use Appetiser\Sms\Contracts\SmsDriver;
use Appetiser\Sms\Exceptions\SmsSendingFailedException;
use Appetiser\Sms\SmsMessage;
use Aws\Exception\AwsException;
use Aws\Sns\SnsClient;

class SnsDriver implements SmsDriver
{
    public function __construct(private readonly string $region)
    {
        //
    }

    public function send(string $phoneNumber, SmsMessage $message): void
    {
        $client = new SnsClient([
            'region' => $this->region,
            'version' => 'latest',
        ]);

        try {
            $client->publish([
                'Message' => $message->getBody(),
                'PhoneNumber' => $phoneNumber,
            ]);
        } catch (AwsException $e) {
            throw new SmsSendingFailedException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
