<?php

namespace Appetiser\Admin\Enums;

use BenSampo\Enum\Attributes\Description;
use BenSampo\Enum\Enum;

final class AdminRole extends Enum
{
    #[Description('Super Admin')]
    const SUPER_ADMIN = 'SUPER_ADMIN';

    #[Description('Admin')]
    const ADMIN = 'ADMIN';
}
