<?php

namespace App\Enums;

use Konekt\Enum\Enum;

class ChatStatusEnum extends Enum
{
    const NEW_MESSAGE = 'New message';

    const AWAITING_REPLY = 'Awaiting reply';

    const YOU_SENT_PAIR_REQUEST = 'You sent a pair request';

    const DECLINED_PAIR_REQUEST = 'Declined pair request';
}
