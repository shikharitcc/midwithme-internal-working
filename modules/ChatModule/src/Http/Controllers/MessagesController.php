<?php

namespace Appetiser\Chat\Http\Controllers;

use App\Enums\ChatMessageType;
use Appetiser\Chat\Actions\Channels\ReactivateChannelIfMumRequestedChatAgain;
use Appetiser\Chat\Actions\Channels\SendChatAlerts;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Enums\MessageEvent;
use Appetiser\Chat\Http\Resources\MessageResource;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Appetiser\Media\Enums\MediaCollectionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Response;

class MessagesController extends Controller
{
    use AuthorizesRequests;
    use BroadcastToChannel;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function index(Request $request, Channel $channel): AnonymousResourceCollection
    {
        $this->authorize('viewAny', [Message::class, $channel]);

        /** @var Model $user */
        $user = $request->user();

        $messages = QueryBuilder::for(Message::class)
            ->where('channel_id', $channel->getKey())
            ->with(['sender.model.avatar', 'attachments', 'linkPreview'])
            ->withIsReadByUser($user)
            ->whereNotBlockedFor($user)
            ->excludeDeletedConversationFor($user)
            ->filterMessage($user)
            ->latest()
            ->paginate($request->perPage());

        return MessageResource::collection($messages)
            ->additional([
                'meta' => [
                    'last_read_at' => $user->getLastReadAtForChannel($channel),
                    'unread_count' => $user->getUnreadCountForChannel($channel),
                ],
            ]);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(Request $request, Channel $channel): JsonResponse|JsonResource
    {
        Gate::authorize('create', [Message::class, $channel]);

        $request->validate([
            'data' => Rule::requiredIf(function () use ($request) {
                return blank($request->file('attachments'));
            }),
        ]);

        /** @var \Appetiser\Auth\Models\User $user */
        $user = $request->user();

        $attachments = collect();

        /**
         * When there is an attachment, we are going to prepare and upload the attachment first.
         * This way, we don't lock our database transaction when image upload or video upload
         * takes time to load.
         */
        if ($request->hasFile('attachments')) {
            collect(Arr::wrap($request->file('attachments')))
                ->map(function ($file) use ($channel, &$attachments) {
                    $attachments->push(
                        $channel->addMedia($file)
                            ->usingName(Str::uuid())
                            ->toMediaCollection(MediaCollectionType::UNASSIGNED)
                    );
                });
        }

        $data = DB::transaction(function () use ($user, $request, $channel, $attachments) {
            ReactivateChannelIfMumRequestedChatAgain::init()->execute($user, $channel);

            $message = $channel->sendMessage(
                senderUser: $user,
                data: $request->input('data'),
                type: ChatMessageType::TEXT,
                attachments: $attachments
            );

            $hasEventsSent = SendChatAlerts::init()
                ->execute(
                    senderUser: $user,
                    channel: $channel,
                    message: $message
                );

            return [
                'message' => $message,
                'has_events_sent' => $hasEventsSent,
            ];
        });

        if (config('app.env') === 'testing') {
            return JsonResource::make([
                'message' => $data['message'],
                'has_events_sent' => $data['has_events_sent'],
            ]);
        }

        return $this->respondWithEmptyData();
    }

    public function removeForYou(Request $request, Channel $channel, $messageId): JsonResponse
    {
        $message = Message::query()
            ->where('channel_id', $channel->getKey())
            ->findOrFail($messageId);

        $user = $request->user();

        $memberDetail = $user->getMemberDetailForChannel($channel);

        // todo: move authorization to policy
        abort_if(is_null($memberDetail), Response::HTTP_FORBIDDEN);

        abort_unless($message->isSender($memberDetail), Response::HTTP_FORBIDDEN);

        $message->blockFor($user);

        return $this->respondWithEmptyData();
    }

    public function removeForEveryone(Request $request, Channel $channel, $messageId): JsonResponse
    {
        /** @var Message $message */
        $message = Message::query()
            ->where('channel_id', $channel->getKey())
            ->findOrFail($messageId);

        $user = $request->user();

        $memberDetail = $user->getMemberDetailForChannel($channel);

        abort_if(is_null($memberDetail), Response::HTTP_FORBIDDEN);

        abort_unless($message->isSender($memberDetail), Response::HTTP_FORBIDDEN);

        $message->delete();

        $payload = Arr::only($message->toArray(), 'id');

        $this->broadcastToChannel($channel->getChannelName(), MessageEvent::DELETED, $payload);

        $this->broadcastToChannelMembers($channel, ChannelEvent::MESSAGE_DELETED, $payload);

        return $this->respondWithEmptyData();
    }

    /**
     * Marks the point where messages should be ignored based on users
     * deleted conversation date.
     */
    public function deleteConversation(Request $request, Channel $channel): JsonResponse
    {
        $request->user()
            ->deleteConversationFor($channel);

        return $this->respondWithEmptyData();
    }
}
