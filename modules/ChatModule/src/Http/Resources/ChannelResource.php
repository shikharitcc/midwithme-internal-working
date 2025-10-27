<?php

namespace Appetiser\Chat\Http\Resources;

use App\Http\Resources\ChannelRequestResource;
use App\Http\Resources\ChannelStatusResource;
use App\Http\Resources\MumPairRequestResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ChannelResource extends JsonResource
{
    public function toArray($request): array
    {
        $resource = [
            'id' => $this->id,
            'type' => $this->type,
            'visibility' => $this->visibility,
            'channel_id' => $this->channel_id,
            'slug' => $this->slug,
            'meta' => $this->meta,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'members_count' => $this->members_count ?: 0,
            'messages_count' => $this->messages_count ?: 0,
            'unread_count' => $this->unread_count ?: 0,
            'chat_requires_approval' => $this->chat_requires_approval ?: false,
            'last_message' => MessageResource::make($this->whenLoaded('lastMessage')),
            'admins' => $this->whenLoaded('admins', function () {
                return $this->admins->map(function ($admin) {
                    return [
                        'id' => $admin->getKey(),
                        'model_id' => $admin->model_id,
                        'model_type' => $admin->model_type,
                    ];
                });
            }),
            'members' => MemberResource::collection($this->whenLoaded('members')),
            'channel_request' => ChannelRequestResource::make($this->whenLoaded('channelRequest', function () {
                return $this->channelRequest->first();
            })),
            'mum_pair_request' => MumPairRequestResource::make($this->whenLoaded('mumPairRequest')),
            'channel_status' => ChannelStatusResource::make($this->whenLoaded('currentChannelStatus')),

            $this->whenAppended('chat_status', $this->merge([
                'chat_status' => $this->chat_status,
            ])),
        ];

        $this->whenLoaded('channelMemberDetail', function () use (&$resource) {
            $resource = array_merge($resource, [
                'last_read_at' => $this->channelMemberDetail->last_read_at,
                'muted_at' => $this->channelMemberDetail->muted_at,
            ]);
        });

        return $resource;
    }
}
