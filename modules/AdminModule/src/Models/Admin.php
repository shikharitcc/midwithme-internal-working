<?php

namespace Appetiser\Admin\Models;

use App\Models\Traits\HasActivityLog;
use Appetiser\Admin\Factories\AdminFactory;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements FilamentUser, HasAvatar, HasMedia
{
    use HasActivityLog,
        HasApiTokens,
        HasFactory,
        HasRoles,
        InteractsWithMedia,
        Notifiable;

    /**
     * The default guard to use
     * This will use by laravel permission package to determine the guard to use
     *
     * @var string
     */
    protected $guard_name = 'admin';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $fillable = [
        'name',
        'password',
        'email',
    ];

    protected static function newFactory(): AdminFactory
    {
        return AdminFactory::new();
    }

    public function role()
    {
        return $this->roles()->limit(1);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar?->getFullUrl();
    }

    public function avatar(): MorphOne
    {
        return $this->morphOne(Media::class, 'model')
            ->where('collection_name', MediaCollectionType::AVATAR);
    }
}
