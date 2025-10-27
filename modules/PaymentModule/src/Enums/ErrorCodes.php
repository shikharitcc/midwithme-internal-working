<?php

namespace Appetiser\Payment\Enums;

use BenSampo\Enum\Contracts\LocalizedEnum;
use BenSampo\Enum\Enum;

final class ErrorCodes extends Enum implements LocalizedEnum
{
    const STRIPE_CONNECT_NOT_FOUND = 'STRIPE_CONNECT_NOT_FOUND';

    const STRIPE_CONNECT_PAYOUTS_DISABLED = 'STRIPE_CONNECT_PAYOUTS_DISABLED';
}
