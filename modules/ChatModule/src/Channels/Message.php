<?php

namespace Appetiser\Chat\Channels;

class Message
{
    protected ?string $event;

    protected array $payload = [];

    public function getEvent(): string
    {
        return $this->event;
    }

    public function setEvent(string $event): Message
    {
        $this->event = $event;

        return $this;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }

    public function setPayload(array $payload): Message
    {
        $this->payload = $payload;

        return $this;
    }
}
