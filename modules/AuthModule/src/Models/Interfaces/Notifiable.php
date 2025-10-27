<?php

namespace Appetiser\Auth\Models\Interfaces;

interface Notifiable
{
    public function getKey();

    public function getMorphClass();
}
