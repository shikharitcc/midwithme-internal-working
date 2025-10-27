<?php

namespace App\Models;

use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivityLog extends Model
{
    use HasFactory, MassPrunable;

    protected $fillable = ['user_id', 'method', 'path'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user');
    }

    public function prunable()
    {
        return static::where('created_at', '<=', now()->subWeek());
    }
}
