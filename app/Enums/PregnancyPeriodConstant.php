<?php

namespace App\Enums;

use BenSampo\Enum\Attributes\Description;
use BenSampo\Enum\Enum;

class PregnancyPeriodConstant extends Enum
{
    #[Description('Average Pregnancy Period (40 weeks)')]
    const AVERAGE_PREGNANCY_PERIOD = 40;
}
