<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class NotificationDataBuilder
{
    private Model $model;

    private Model $sender;

    private string $message;

    private ?string $url = null;

    private ?string $buttonText = null;

    public static function init(): static
    {
        return new static;
    }

    public function setMessage(string $message): self
    {
        $this->message = $message;

        return $this;
    }

    public function setActor(Model $sender): self
    {
        $this->sender = $sender;

        return $this;
    }

    public function setSubject(Model $model): self
    {
        $this->model = $model;

        return $this;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function setButtonText(string $buttonText): self
    {
        $this->buttonText = $buttonText;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'message' => $this->message,
            'subject_type' => $this->model->getMorphClass(),
            'subject_id' => $this->model->getKey(),
            'actor_type' => $this->sender->getMorphClass(),
            'actor_id' => $this->sender->getKey(),
            'url' => $this->url ? config('app.frontend_url')."{$this->url}" : null,
            'button_text' => $this->buttonText,
        ];
    }
}
