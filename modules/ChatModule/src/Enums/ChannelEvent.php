<?php

namespace Appetiser\Chat\Enums;

use BenSampo\Enum\Enum;

final class ChannelEvent extends Enum
{
    const CREATED = 'channel:created';

    const UPDATED = 'channel:updated';

    const MESSAGE_REQUESTED = 'channel:message:request';

    const MESSAGE_CREATED = 'channel:message:created';

    const MESSAGE_DELETED = 'channel:message:deleted';

    const MESSAGE_ENABLED = 'channel:message:enabled';

    const PAIR_REQUEST_CREATED = 'channel:pair-request:created';

    const PAIR_REQUEST_CANCELLED = 'channel:pair-request:cancelled';

    const PAIR_REQUEST_ACCEPTED = 'channel:pair-request:accepted';
    
    const PAIR_REQUEST_UNACCEPTED = 'channel:pair-request:unaccepted';

    const PAIR_REQUEST_DECLINED = 'channel:pair-request:declined';

    const PAIR_REQUEST_UNPAIRED = 'channel:pair-request:unpaired';

}
