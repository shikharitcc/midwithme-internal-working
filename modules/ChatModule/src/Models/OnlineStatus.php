<?php

namespace Appetiser\Chat\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineStatus extends Model
{
    protected $table = 'chat_online_status';

    public $timestamps = false;

    protected $fillable = [
        'status',
        'last_active_at',
    ];

    public $casts = [
        'status' => 'integer',
        'last_active_at' => 'datetime',
    ];
}
