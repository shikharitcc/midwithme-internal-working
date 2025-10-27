<?php

namespace Appetiser\SearchLocation\Facades;

use Appetiser\SearchLocation\Contracts\Places\Api;
use Illuminate\Support\Facades\Facade;

class Places extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Api::class;
    }
}
