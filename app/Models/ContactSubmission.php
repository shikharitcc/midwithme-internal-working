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

class ContactSubmission extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = ['email', 'subject', 'description', 'status'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionType::CONTACT_SUBMISSION)
            ->registerMediaConversions(function () {
                $this->addMediaConversion('thumb')->width(254);
            });
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Media::class, 'model_id')
            ->where('collection_name', MediaCollectionType::CONTACT_SUBMISSION);
    }
}
