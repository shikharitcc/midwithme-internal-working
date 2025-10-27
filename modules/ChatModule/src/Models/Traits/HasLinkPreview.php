<?php

namespace Appetiser\Chat\Models\Traits;

use Appetiser\Chat\Models\LinkPreview;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Arr;

trait HasLinkPreview
{
    /**
     * Boot the trait.
     */
    public static function bootHasLinkPreview(): void
    {
        // Create the link preview after the model is created
        static::created(function ($model) {
            $model->createLinkPreview();
        });
    }

    /**
     * Get the link preview.
     */
    public function linkPreview(): MorphOne
    {
        return $this->morphOne(LinkPreview::class, 'model');
    }

    /**
     * Create the link preview.
     */
    public function createLinkPreview(): ?LinkPreview
    {
        $url = $this->getLink();

        if ($url === null) {
            return null;
        }

        $OgMetaData = $this->getOpenGraphMetaData($url);

        return $this->linkPreview()->create([
            'model_id' => $this->id,
            'model_type' => get_class($this),
            'url' => $url,
            'title' => Arr::get($OgMetaData, 'title'),
            'description' => Arr::get($OgMetaData, 'description'),
            'type' => Arr::get($OgMetaData, 'type'),
            'image_url' => Arr::get($OgMetaData, 'image:secure_url', Arr::get($OgMetaData, 'image')),
            'raw' => $OgMetaData,
        ]);
    }

    /**
     * Get model the attribute value with the link.
     * Override this function if needed per model.
     */
    protected function getAttrValueWithLink(): ?string
    {
        return $this->data;
    }

    /**
     * Extract the link from the attribute value.
     */
    protected function getLink(): ?string
    {
        preg_match('/(https?:\/\/[^\s]+)/', $this->getAttrValueWithLink(), $matches);

        // Only get the first match
        return $matches[0] ?? null;
    }

    /**
     * Get the Open Graph meta data from the link.
     *
     * @example
     * [
     * 'charset' => 'UTF8',
     * 'viewport' => 'width=device-width, initial-scale=1.0, maximum-scale=1.0, minimal-ui',
     * 'mobile-web-app-capable' => 'yes',
     * 'apple-mobile-web-app-capable' => 'yes',
     * 'apple-mobile-web-app-title' => 'Unsplash',
     * 'application-name' => 'Unsplash',
     * 'author' => 'Unsplash',
     * 'msapplication-config' => 'browserconfig.xml',
     * 'msapplication-TileColor' => '#ffffff',
     * 'msapplication-TileImage' => 'https://unsplash.com/mstile-144x144.png',
     * 'theme-color' => '#ffffff',
     * 'description' => 'Beautiful, free images and photos that you can download and use for any project. Better than any royalty free or stock photos.',
     * 'twitter:site' => '@unsplash',
     * 'twitter:title' => 'Beautiful Free Images & Pictures | Unsplash',
     * 'twitter:description' => 'Beautiful, free images and photos that you can download and use for any project. Better than any royalty free or stock photos.',
     * 'twitter:url' => 'https://unsplash.com/',
     * 'twitter:card' => 'summary_large_image',
     * 'twitter:image' => 'https://images.unsplash.com/photo-1546486610-e9fe4f1e6751?ixlib=rb-1.2.1&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=1080&fit=max&ixid=eyJhcHBfaWQiOjEyMDd9',
     * 'title' => 'Beautiful Free Images & Pictures | Unsplash',
     * 'type' => 'website',
     * 'url' => 'https://unsplash.com/',
     * 'image' => 'http://images.unsplash.com/photo-1546486610-e9fe4f1e6751?ixlib=rb-1.2.1&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=1080&fit=max&ixid=eyJhcHBfaWQiOjEyMDd9',
     * 'image:secure_url' => 'https://images.unsplash.com/photo-1546486610-e9fe4f1e6751?ixlib=rb-1.2.1&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=1080&fit=max&ixid=eyJhcHBfaWQiOjEyMDd9',
     * ]
     */
    protected function getOpenGraphMetaData(string $link): array
    {
        return (new \shweshi\OpenGraph\OpenGraph)->fetch($link, true);
    }
}
