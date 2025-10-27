<?php

namespace App\Support\Filament;

trait RedirectToIndex
{
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
