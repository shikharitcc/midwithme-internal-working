<?php

namespace Appetiser\Chat;

interface ChatOccupant
{
    /**
     * The client id that will be provided to ably.
     */
    public function getClientIdentifier(): string;
}
