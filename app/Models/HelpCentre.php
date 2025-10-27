<?php

namespace App\Models;

use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class HelpCentre extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = ['user_id', 'subject', 'description'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionType::HELP_CENTRE)
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')->width(254);
            });
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Media::class, 'model_id')
            ->where('collection_name', MediaCollectionType::HELP_CENTRE);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
