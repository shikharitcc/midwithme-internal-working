<?php

namespace App\Enums;

use BenSampo\Enum\Attributes\Description;
use BenSampo\Enum\Enum;

class ChatChannelStatusType extends Enum
{
    #[Description('Active')]
    const ACTIVE = 'active';

    #[Description('Disabled')]
    const DISABLED = 'disabled';
}
