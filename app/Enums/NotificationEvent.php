<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class NotificationEvent extends Enum
{
    const CREATED = 'notification:created';

    const UPDATED = 'notification:updated';

    const HIDDEN = 'notification:hidden';
}
