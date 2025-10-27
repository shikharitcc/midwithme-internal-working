<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class StripeCheckoutStatus extends Enum
{
    const COMPLETE = 'complete';
    
    const EXPIRED = 'expired';
    
    const OPEN = 'open';
}
