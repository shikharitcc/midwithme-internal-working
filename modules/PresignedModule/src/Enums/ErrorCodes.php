<?php

namespace Appetiser\PreSigned\Enums;

use BenSampo\Enum\Contracts\LocalizedEnum;
use BenSampo\Enum\Enum;

final class ErrorCodes extends Enum implements LocalizedEnum
{
    public const MEDIA_EXCEEDS_MAX_FILE_SIZE = 'MEDIA_EXCEEDS_MAX_FILE_SIZE';

    public const FORBIDDEN = 'FORBIDDEN';
}
