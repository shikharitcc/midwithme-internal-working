<?php

namespace App\Http\Controllers\Api\V1\Mums\Chat;

use App\Events\FirstMessageSent;
use App\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class MessagesController extends Controller
{
    public function storeDefaultMessage(Request $request, Channel $channel): JsonResponse
    {
        $this->authorize('createDefault', [Message::class, $channel]);

        /** @var User $user */
        $user = $request->user();

        $memberDetail = $user->getMemberDetailForChannel($channel);
        $otherMemberUser = $channel->getPrivateChannelMember()->model;

        abort_if(is_null($memberDetail), Response::HTTP_FORBIDDEN);

        $message = DB::transaction(function () use ($user, $channel, $otherMemberUser) {
            $message = $channel->sendMessage(
                senderUser: $user,
                data: (new Message)->defaultMessage($otherMemberUser->primary_name)
            );

            $channel->updateLastActivity();

            $user->updateLastReadAtForChannel($channel);

            event(new FirstMessageSent($message));

            return $message;
        });

        MessageCreated::dispatch($message);

        return $this->respondWithEmptyData();
    }
}
