<?php

namespace Appetiser\Chat\Channels;

interface HasUserAblyChannel
{
    public function routeNotificationForUserAblyChannel($notification): string;
}
