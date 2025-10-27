<?php

use Appetiser\Chat\Http\Controllers\AuthenticateController;
use Appetiser\Chat\Http\Controllers\ChannelController;
use Appetiser\Chat\Http\Controllers\MemberController;
use Appetiser\Chat\Http\Controllers\MessagesController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:api'], function () {
    Route::post('auth', AuthenticateController::class);

    Route::get('channels', [ChannelController::class, 'index']);

    Route::get('channels/request', [ChannelController::class, 'chatRequest']);

    Route::post('channels', [ChannelController::class, 'store']);

    Route::get('channels/{channel}', [ChannelController::class, 'show']);

    Route::post('channels/{channel}/accept-request', [ChannelController::class, 'acceptRequest']);

    Route::post('channels/{channel}/decline-request', [ChannelController::class, 'declineRequest']);

    Route::post('channels/{channel}/read', [ChannelController::class, 'read']);

    Route::post('channels/{channel}/mute', [ChannelController::class, 'mute']);

    Route::post('channels/{channel}/unmute', [ChannelController::class, 'unmute']);

    Route::post('channels/{channel}/join', [ChannelController::class, 'join']);

    Route::post('channels/{channel}/leave', [ChannelController::class, 'leave']);

    Route::get('channels/by-user/{user}', [ChannelController::class, 'getChannelByUser']);

    Route::delete('channels/{channel}/messages', [MessagesController::class, 'deleteConversation']);

    Route::apiResource('channels.messages', MessagesController::class);

    Route::delete('channels/{channel}/messages/{message}/remove-for-you', [MessagesController::class, 'removeForYou']);

    Route::delete(
        'channels/{channel}/messages/{message}/remove-for-everyone',
        [MessagesController::class, 'removeForEveryone']
    );

    Route::get('channels/{channel}/members', [MemberController::class, 'index']);

    Route::post('channels/{channel}/add-admin', [MemberController::class, 'addAdmin']);

    Route::post('channels/{channel}/remove-admin', [MemberController::class, 'removeAdmin']);

    Route::post('channels/{channel}/add', [MemberController::class, 'add']);

    Route::post('channels/{channel}/remove', [MemberController::class, 'remove']);
});
