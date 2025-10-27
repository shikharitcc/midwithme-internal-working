<?php

namespace Appetiser\Chat\Actions\Channels;

use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Factory\ChannelFactory;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EstablishGroupChat extends EstablishChat
{
    use BroadcastToChannel;

    protected ?string $slug;

    protected ?string $label;

    public function withSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function withLabel(string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function execute(): Channel
    {
        if (filled($this->slug)) {
            if ($channel = Channel::where('slug', Str::slug($this->slug))->first()) {
                return $channel;
            }
        }

        /** @var Model $initiator */
        $initiator = $this->initiator ?: auth()->user();
        //
        $members = $this->getMembersAsUserModel();

        $channel = ChannelFactory::createGroupChatWith($members)
            ->when(filled($this->label), function (ChannelFactory $factory) {
                $factory->withLabel($this->label);
            })
            ->when(filled($this->slug), function (ChannelFactory $factory) {
                $factory->withSlug($this->slug);
            })
            ->asPublic()
            ->save();

        // Tag as initiator
        $initiatorMemberDetail = $channel->getMemberDetail($initiator);
        $initiatorMemberDetail->meta->set([
            'is_initiator' => true,
            'role' => 'admin',
        ]);
        $initiatorMemberDetail->save();

        // Set the channel initiator
        $channel->meta->set([
            'initiator_id' => $initiator->getKey(),
            'initiator_member_id' => $initiatorMemberDetail->getKey(),
        ]);
        $channel->save();

        // Broadcast an update to all members.
        $this->broadcastToChannelMembers(
            $channel,
            ChannelEvent::CREATED,
            (array) ChannelResource::make($channel)
                ->toResponse(request())
                ->getData()
        );

        return $channel;
    }
}
