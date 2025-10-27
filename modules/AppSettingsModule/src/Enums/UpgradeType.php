<?php

namespace Appetiser\AppSettings\Enums;

use BenSampo\Enum\Enum;

final class UpgradeType extends Enum
{
    public const REQUIRED = 'required';

    public const RECOMMENDED = 'recommended';

    public const DEFAULT = 'default';
}
