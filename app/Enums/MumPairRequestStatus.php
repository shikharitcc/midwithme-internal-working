<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class MumPairRequestStatus extends Enum
{
    const PENDING = 'Pending';

    const ACCEPTED = 'Accepted';

    const DECLINED = 'Declined';

    const UNPAIRED = 'Unpaired';
}
