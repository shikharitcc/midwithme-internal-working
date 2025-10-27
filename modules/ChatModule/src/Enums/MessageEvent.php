<?php

namespace Appetiser\Chat\Enums;

use BenSampo\Enum\Enum;

final class MessageEvent extends Enum
{
    const CREATED = 'message:created';

    const READ = 'message:read';

    const DELETED = 'message:deleted';
}
