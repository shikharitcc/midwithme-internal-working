<?php

namespace Appetiser\Chat\Enums;

use BenSampo\Enum\Enum;

final class OnlineStatus extends Enum
{
    const OFFLINE = 0;

    const ACTIVE = 1;

    const AWAY = 2;

    const DO_NOT_DISTURB = 3;

    const INVISIBLE = 4;
}
