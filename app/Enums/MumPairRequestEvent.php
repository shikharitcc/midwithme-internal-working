<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class MumPairRequestEvent extends Enum
{
    const ACCEPTED = 'mum_pair_request:accepted';

    const UNPAIRED = 'mum_pair_request:unpaired';

    const UNACCEPTED = 'mum_pair_request:unaccepted';
}
