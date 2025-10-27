<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeTierLimiter extends Model
{
    protected $fillable = [
        'type',
        'user_id',
        'viewed_user_id',
        'expired_at',
    ];

    protected $casts = [
        'expired_at' => 'timestamp',
    ];
}
