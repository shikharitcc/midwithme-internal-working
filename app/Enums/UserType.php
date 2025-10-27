<?php

namespace App\Enums;

use BenSampo\Enum\Attributes\Description;
use Konekt\Enum\Enum;

class UserType extends Enum
{
    #[Description('Mum')]
    const MUM = 'mum';

    #[Description('Student Midwife')]
    const STUDENT_MIDWIFE = 'student_midwife';
}
