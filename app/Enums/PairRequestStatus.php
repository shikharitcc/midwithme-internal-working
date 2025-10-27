<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class PairRequestStatus extends Enum
{
    const PAIRED = 'Paired';

    const REJECTED = 'Rejected';

    const UNPAIRED = 'Unpaired';

    const CANCELLED = 'Cancelled';

    const WAITING = 'Waiting';
}
