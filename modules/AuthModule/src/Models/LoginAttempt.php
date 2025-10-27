<?php

namespace Appetiser\Auth\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\LoginAttempt
 *
 * @property int $user_id
 * @property string $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class LoginAttempt extends Model
{
    protected $fillable = [
        'username',
        'ip_address',
    ];

    public function hasTooManyAttempts()
    {
        $maxAttempts = config('app.login_attempt_count', 3);
        $decayMinutes = config('app.login_decay_minutes', 3);

        return $this->where('username', $this->username)
            ->where('ip_address', $this->ip_address)
            ->where('created_at', '>=', now()->subMinutes($decayMinutes))
            ->count() >= $maxAttempts;
    }
}
