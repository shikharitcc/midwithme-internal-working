<?php

namespace Appetiser\Sms\Services;

use Illuminate\Support\Manager;

class SmsManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return $this->config->get('appetiser.sms.driver');
    }
}
