<?php

namespace Appetiser\AppSettings\Enums;

use BenSampo\Enum\Attributes\Description;
use BenSampo\Enum\Enum;

final class Platform extends Enum
{
    #[Description('iOS')]
    public const IOS = 'ios';

    #[Description('Android')]
    public const ANDROID = 'android';
}
