<?php

namespace App\Services;

class ChatMessageAlertBuilder
{
    public string $iconUrl;

    public string $shortText;

    public string $fullText;

    public array $extras = [];

    public static function init()
    {
        return new static;
    }

    public function setShortText(string $shortText): self
    {
        $this->shortText = $shortText;

        return $this;
    }

    public function setFullText(string $fullText): self
    {
        $this->fullText = $fullText;

        return $this;
    }

    public function setIconUrl(string $iconUrl): self
    {
        $this->iconUrl = $iconUrl;

        return $this;
    }

    public function toJson(): string
    {
        return json_encode([
            'icon_url' => $this->iconUrl,
            'short_text' => $this->shortText,
            'full_text' => $this->fullText,
        ]);
    }

    /** Add arbitrary key/value to the payload */
    public function addExtra(string $key, mixed $value): self
    {
        $this->extras[$key] = $value;

        return $this;
    }

    /**
     * Conditionally mutate the builder:
     *   $builder->when(!$flag, fn ($b) => $b->addExtra('cta', …));
     */
    public function when(bool $condition, callable $callback): self
    {
        if ($condition) {
            $callback($this);
        }

        return $this;
    }
}
