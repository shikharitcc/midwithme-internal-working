<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class UserChannelEvent extends Enum
{
    const UPDATED = 'user_channel:updated';

    const MESSAGE_CREATED = 'user_channel:message:created';

    const MESSAGE_READ = 'user_channel:message:read';
}
