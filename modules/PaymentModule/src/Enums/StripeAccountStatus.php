<?php

namespace Appetiser\Payment\Enums;

use BenSampo\Enum\Enum;

class StripeAccountStatus extends Enum
{
    const PENDING = 'pending';

    const ACTIVE = 'active';
}
