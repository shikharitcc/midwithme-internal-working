<?php

namespace Appetiser\Payment\Enums;

use BenSampo\Enum\Enum;

class StripeConnectStatus extends Enum
{
    const __DEFAULT = self::ACTIVE;

    const ACTIVE = 'Active';

    const PENDING = 'Pending';
}
