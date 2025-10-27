<?php

namespace App\Models;

use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WhitelistEmail extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'email', 'email');
    }

    public function isBlocked(): bool
    {
        return filled($this->blocked_at);
    }
}
