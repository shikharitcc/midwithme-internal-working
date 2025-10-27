<?php

namespace Appetiser\Auth\Models;

use App\Models\StudentMidwife;
use App\Models\Traits\HasActivityLog;
use App\Models\Traits\InteractsWithMessage;
use App\Models\Traits\StudentMidwife\OrderByLocationDistance;
use App\Models\Traits\StudentMidwife\OrderByMatchedHospital;
use App\Models\Traits\StudentMidwife\OrderByMatchedInterests;
use App\Models\Traits\User\EagerLoadMatchedUserInterests;
use App\Services\HubSpotService;
use Appetiser\AppSettings\Settings\SubscriptionSettings;
use Appetiser\Auth\Enums\UsernameType;
use Appetiser\Auth\Factories\UserFactory;
use Appetiser\Auth\Models\Interfaces\Notifiable as NotifiableInterface;
use Appetiser\Auth\Models\Traits\HasAccountable;
use Appetiser\Auth\Models\Traits\HasAvatar;
use Appetiser\Auth\Models\Traits\HasUserInterests;
use Appetiser\Auth\Models\Traits\InteractsWithChangeRequest;
use Appetiser\Auth\Models\Traits\InteractsWithSubscription;
use Appetiser\Auth\Models\Traits\InteractsWithUserChannel;
use Appetiser\Auth\Models\Traits\InteractsWithUserNotificationSettings;
use Appetiser\Auth\Models\Traits\InteractsWithVerificationToken;
use Appetiser\Auth\Models\Traits\ManagesOneTimePassword;
use Appetiser\Auth\Models\Traits\PairRequestBroadcaster;
use Appetiser\Auth\Models\Traits\SendNotification;
use Appetiser\Auth\Observers\UserObserver;
use Appetiser\Auth\Support\BypassCodeValidator;
use Appetiser\Auth\Support\CodeGenerator;
use Appetiser\Auth\Support\ValidatesPhone;
use Appetiser\Chat\Channels\HasUserAblyChannel;
use Appetiser\Chat\ChatOccupant;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Models\Traits\HandlesOnlineStatus;
use Appetiser\Chat\Models\Traits\HasFreeTier;
use Appetiser\Chat\Models\Traits\ManagesChannel;
use Appetiser\Reporting\Models\Traits\CanBeReported;
use Appetiser\Sms\Notifications\Channels\SmsChannel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements \Appetiser\Auth\Contracts\User, ChatOccupant, HasMedia, HasUserAblyChannel, MustVerifyEmail, NotifiableInterface
{
    use Billable;
    use BypassCodeValidator;
    use CanBeReported;
    use EagerLoadMatchedUserInterests;
    use HandlesOnlineStatus;
    use HasAccountable;
    use HasActivityLog;
    use HasApiTokens;
    use HasAvatar;
    use HasFactory;
    use HasFreeTier;
    use HasRoles;
    use HasUserInterests;
    use InteractsWithChangeRequest;
    use InteractsWithMessage;
    use InteractsWithSubscription;
    use InteractsWithUserChannel;
    use InteractsWithUserNotificationSettings;
    use InteractsWithVerificationToken;
    use ManagesChannel;
    use ManagesOneTimePassword {
        hasValidOneTimePassword as traitHasValidOneTimePassword;
    }
    use Notifiable;
    use OrderByLocationDistance;
    use OrderByMatchedHospital;
    use OrderByMatchedInterests;
    use PairRequestBroadcaster;
    use SendNotification;
    use ValidatesPhone;

    /**
     * The default guard to use
     * This will be used by laravel permission package to determine the guard to use
     *
     * @var string
     */
    protected $guard_name = 'api';

    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verification_code',
        'phone_number_verification_code',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_number_verified_at' => 'datetime',
        'onboarded_at' => 'datetime',
        'bypass_subscription_until' => 'datetime',
    ];

    protected $appends = ['full_name'];

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)
            ->withBlocked()
            ->first();
    }

    protected static function booted(): void
    {
        static::observe(UserObserver::class);

        static::addGlobalScope('blocked', function (Builder $query) {
            $query->whereNull('blocked_at');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function passwordReset(): HasOne
    {
        return $this->hasOne(PasswordReset::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeSearch(Builder $query, string $search): void
    {
        $query->where(function ($query) use ($search) {
            $query->where('first_name', 'LIKE', "%$search%")
                ->orWhere('last_name', 'LIKE', "%$search%")
                ->orWhere('email', 'LIKE', "%$search%")
                ->orWhere('phone_number', 'LIKE', "%$search%");
        });
    }

    public function scopeSearchByEmail(Builder $query, string $email): void
    {
        $email = urlencode($email);
        $email = str_replace('+', '%2B', $email);
        $email = urldecode($email);

        $query->where('email', 'LIKE', "%{$email}%");
    }

    public function scopeWithBlocked(Builder $query): void
    {
        $query->withoutGlobalScope('blocked');
    }

    public function scopeOnlyBlocked(Builder $query): void
    {
        $query->withoutGlobalScope('blocked');
        $query->whereNotNull('blocked_at');
    }

    public function scopeOnlyNonOnBoarded(Builder $query): void
    {
        $query->whereNull('onboared_at');
    }

    public function scopeHasUsername(Builder $query, string $username): void
    {
        $query->where('email', $username);
        $query->orWhere('phone_number', $this->cleanPhoneNumber($username));
    }

    //for student wives scopes
    //filters that has the same hospital
    public function scopeStudentMidwifeMatchHospital(Builder $query, string $hospital_id): void
    {
        $query->where(function (Builder $query) use ($hospital_id) {
            $query->where('accountable_type', (new StudentMidwife)->getMorphClass())
                ->whereHasMorph('accountable', [StudentMidwife::class], function (Builder $query) use ($hospital_id) {
                    $query->whereHas('studentMidwifeHospitals', function (Builder $query) use ($hospital_id) {
                        $query->where('hospital_id', $hospital_id);
                    });
                });
        });
    }

    //filters that has the same interests
    public function scopeStudentMidwifeMatchInterests(Builder $query, string $interest_ids): void
    {
        $interest_ids = explode(',', $interest_ids);
        $query->where(function (Builder $query) use ($interest_ids) {
            $query->where('accountable_type', (new StudentMidwife)->getMorphClass())
                ->whereHas('userInterests', function (Builder $query) use ($interest_ids) {
                    $query->whereIn('interest_id', $interest_ids);
                });
        });
    }

    public function scopeHasNoActiveSubscription(Builder $query): void
    {
        $query->where(function (Builder $query) {
            $query->whereHas('currentSubscription', function (Builder $query) {
                $query->ended();
            });
            $query->orWhereDoesntHave('subscriptions');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Mutator methods
    |--------------------------------------------------------------------------
    */

    /**
     * Remove the plus (+) sign for every phone number
     */
    public function setPhoneNumberAttribute(?string $value): void
    {
        $this->attributes['phone_number'] = $value ? $this->cleanPhoneNumber($value) : $value;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor methods
    |--------------------------------------------------------------------------
    */

    /**
     * Converts the first character of each word in user's full name to uppercase
     */
    public function getFullNameAttribute(): string
    {
        return ucwords(
            implode(' ', [$this->first_name, $this->last_name])
        );
    }

    /**
     * Get verified phone number or email
     */
    public function getVerifiedAccountAttribute(): ?string
    {
        return $this->isEmailVerified() ? $this->email : $this->phone_number;
    }

    public function getPrimaryNameAttribute(): ?string
    {
        return $this->preferred_name ?? $this->first_name ?? $this->last_name;
    }

    public function getUnreadNotificationCountAttribute(): int
    {
        if ($this->relationLoaded('unreadNotifications')) {
            return $this->unreadNotifications->count();
        }

        return 0;
    }

    public function getHasMessagesAttribute(): bool
    {
        return $this->channelMemberDetails()->exists();
    }

    public function getUnreadMessagesCountAttribute(): int
    {
        return Message::query()
            ->onlyUnreadMessageFor($this)
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Helper methods
    |--------------------------------------------------------------------------
    */

    /**
     * Determine if the Stripe model has a given subscription.
     *
     * @param  string  $name
     * @param  string|null  $price
     * @return bool
     */
    public function subscribed($name = 'default', $price = null): bool
    {
        $isBypassSubscriptionEnabled = (new SubscriptionSettings())->is_bypass_enabled;

        if ($isBypassSubscriptionEnabled) {
            return true;
        }

        $subscription = $this->subscription($name);

        if (! $subscription || ! $subscription->valid()) {
            return false;
        }

        return ! $price || $subscription->hasPrice($price);
    }

    public function isValidEmailVerificationCode(?string $code): bool
    {
        /** on debug mode, allow bypass for token validation */
        if ($this->isUsingBypassCode($code, $this->email)) {
            return true;
        }

        // check if code is already expired
        if (! $this->codeIsNotExpired('email', $code)) {
            return false;
        }

        return $code === $this->email_verification_code;
    }

    public function isValidPhoneVerificationCode(?string $code): bool
    {
        /** on debug mode, allow bypass for token validation */
        if ($this->isUsingBypassCode($code)) {
            return true;
        }

        // check if code is already expired
        if (! $this->codeIsNotExpired('phone_number', $code)) {
            return false;
        }

        return $code === $this->phone_number_verification_code;
    }

    public function isVerified(): bool
    {
        return filled($this->email_verified_at) || filled($this->phone_number_verified_at);
    }

    public function isEmailVerified(): bool
    {
        return filled($this->email_verified_at);
    }

    public function isPhoneNumberVerified(): bool
    {
        return filled($this->phone_number_verified_at);
    }

    public function isBlocked(): bool
    {
        return filled($this->blocked_at);
    }

    public function hasEmail(): bool
    {
        return filled($this->email);
    }

    public function hasPhoneNumber(): bool
    {
        return filled($this->phone_number);
    }

    public function hasPassword(): bool
    {
        return filled($this->password);
    }

    public function isOnboarded(): bool
    {
        return filled($this->onboarded_at);
    }

    public function onboard(): void
    {
        if ($this->isOnboarded()) {
            return;
        }

        $date = now();
        if (config('services.hubspot.enabled') && $this->hubspot_contact_id) {

            app(HubSpotService::class)->updateContact([
                'profile_completion_date' => $date,
            ], $this->hubspot_contact_id);
        }

        $this->onboarded_at = $date;
        $this->save();
    }

    public function defaultAvatar(): null
    {
        return null;
    }

    public function verifyEmailNow(): bool
    {
        return $this->update(['email_verified_at' => now()]);
    }

    public function verifyPhoneNumberNow(): bool
    {
        return $this->update(['phone_number_verified_at' => now()]);
    }

    public function isEmailPrimary(): bool
    {
        return $this->primary_username === UsernameType::EMAIL;
    }

    public function isPhonePrimary(): bool
    {
        return $this->primary_username === UsernameType::PHONE_NUMBER;
    }

    public function routeNotificationForSms($notification): ?string
    {
        return $this->phone_number ? $this->uncleanPhoneNumber($this->phone_number) : null;
    }

    public function regenerateVerificationCode($via): void
    {
        $newCode = CodeGenerator::make(5);

        match ($via) {
            'email' => $this->update([
                'email_verification_code' => $newCode,
            ]),
            'phone_number' => $this->update([
                'phone_number_verification_code' => $newCode,
            ]),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | One-Time-Password
    |--------------------------------------------------------------------------
    */

    /**
     * Validates if the one time password is correct.
     *
     * If otp is a valid one time password, it will invalidate the old
     * one and return true.
     */
    public function invalidateIfValidOneTimePassword(string $value): bool
    {
        if ($this->isUsingBypassCode($value)) {
            return true;
        }

        if ($this->traitHasValidOneTimePassword($value)) {
            $this->invalidateOneTimePassword();

            return true;
        }

        return false;
    }

    public function otpChannel(): string
    {
        return SmsChannel::class;
    }

    public function otpDestination(): string
    {
        return $this->uncleanPhoneNumber($this->phone_number);
    }

    private function codeIsNotExpired($via, $code): bool
    {
        return boolval(Cache::get($this->getKey().':'.$via.':verification') === $code);
    }
}
