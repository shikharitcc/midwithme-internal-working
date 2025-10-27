<?php

use App\Models\Mum;
use App\Models\StudentMidwife;

return [
    'resource_map' => [
        //
    ],
    'morph_map' => [
        Mum::class => 'mum',
        StudentMidwife::class => 'student_midwife',
    ],
];
