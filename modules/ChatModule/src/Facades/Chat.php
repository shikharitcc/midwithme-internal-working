<?php

namespace Appetiser\Chat\Facades;

use Appetiser\Chat\ChatManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;

/**
 * @method static ChatManager channel(string $channel, callable|string $callback, array $options = [])
 * @method static mixed auth(Request $request)
 */
class Chat extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ChatManager::class;
    }
}
