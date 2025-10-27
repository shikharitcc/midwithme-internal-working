<?php

use Appetiser\Chat\Facades\Chat;
use Appetiser\Chat\Models\Channel;
use Illuminate\Database\Eloquent\Model;

Chat::channel('app.user.{id}', function ($user, $id) {
    return $user->getKey() == $id;
});

Chat::channel('{uuid}', function (Model $user, $uuid) {
    return Channel::query()
        ->where('channel_id', $uuid)
        ->whereHasMember($user)
        ->exists();
});
