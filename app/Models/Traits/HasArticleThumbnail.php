<?php

namespace App\Models\Traits;

use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Http\UploadedFile;
use Spatie\Image\Manipulations as Img;
use Spatie\MediaLibrary\InteractsWithMedia;

trait HasArticleThumbnail
{
    use InteractsWithMedia;

    public function thumbnail(): MorphOne
    {
        return $this->morphOne(Media::class, 'model')
            ->where('collection_name', MediaCollectionType::ARTICLE_THUMBNAIL);
    }

    /*
    |--------------------------------------------------------------------------
    | Media Collections
    |--------------------------------------------------------------------------
    */

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionType::ARTICLE_THUMBNAIL)
            ->singleFile()
            ->registerMediaConversions(function () {
                // Tiny admin thumb
                $this->addMediaConversion('thumb')
                    ->fit(Img::FIT_CROP, 360, 240)
                    ->format(Img::FORMAT_WEBP)
                    ->nonQueued();

                // FE ‑ normal (≈1 024 px long edge)
                $this->addMediaConversion('preview')
                    ->width(1024)
                    ->format(Img::FORMAT_WEBP)
                    ->quality(85)
                    ->nonQueued();

                // FE ‑ large / retina (≈1 920 px long edge)
                $this->addMediaConversion('large')
                    ->width(1920)
                    ->format(Img::FORMAT_WEBP)
                    ->quality(85)
                    ->nonQueued();
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Remove the thumbnail media.
     */
    public function removeThumbnail(): void
    {
        $this->touch();

        $this->thumbnail()->delete();
    }

    /**
     * Set the thumbnail of the user
     */
    public function setThumbnail(UploadedFile $file): Media
    {
        // Hashing file name
        $name = md5(uniqid(self::class.$this->getKey(), true));
        $fileName = $name.'.'.$file->extension();

        $this->touch();

        return $this->addMedia($file)
            ->usingName($name)
            ->usingFileName($fileName)
            ->toMediaCollection(MediaCollectionType::ARTICLE_THUMBNAIL);
    }

    /**
     * Set the thumbnail using a provided media id.
     * Media Id should belong to unasigned Type.
     */
    public function setThumbnailByMediaId(int $mediaId): Media
    {
        $instance = $this;

        $media = Media::onlyUnassigned()->findOrFail($mediaId);

        $this->touch();

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $media->move($instance, MediaCollectionType::ARTICLE_THUMBNAIL);
    }
}
