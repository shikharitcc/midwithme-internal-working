<?php

namespace Appetiser\Sms;

class SmsMessage
{
    public function __construct(private readonly string $body)
    {
        //
    }

    public function getBody(): string
    {
        return $this->body;
    }
}
