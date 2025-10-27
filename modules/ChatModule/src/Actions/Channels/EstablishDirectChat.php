<?php

namespace Appetiser\Chat\Actions\Channels;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Factory\ChannelFactory;
use Appetiser\Chat\Models\Member;
use Illuminate\Support\Facades\DB;

class EstablishDirectChat extends EstablishChat
{
    public function execute(): Channel
    {
        $members = $this->getMembersAsUserModel();

        // Get the direct channel among the users.
        $channel = Channel::query()
            ->hasDirectChatAmong($members)
            ->first();

        $initiator = $this->initiator ?: auth()->user();

        /**
         * If no channel has been found, create the direct channel among the users.
         */
        if (blank($channel)) {
            $channel = DB::transaction(function () use ($initiator, $members) {
                // Create the direct channel
                $channel = ChannelFactory::createDirectChatWith($members)
                    ->save();

                // Tag as initiator
                $initiatorMemberDetail = $channel->getMemberDetail($initiator);
                $initiatorMemberDetail->meta->set(['is_initiator' => true]);
                $initiatorMemberDetail->save();

                // Set the channel initiator
                $channel->meta->set([
                    'initiator_id' => $initiator->getKey(),
                    'initiator_member_id' => $initiatorMemberDetail->getKey(),
                ]);
                $channel->save();

                /**
                 * Check if the direct chat requires approval and mark the channel as pending.
                 */
                if (config('appetiser.chat.direct_chat.requires_approval', false) && count($members) === 2) {
                    $channel->channelRequest()->create([
                        'sender_id' => $initiatorMemberDetail->getKey(),
                        'recipient_id' => $channel->getMemberDetail(
                            $members->firstWhere('id', '!=', $initiator->getKey())
                        )->getKey(),
                    ]);
                }

                $channel->members->each(function (Member $member) {
                    /** @var User $memberUser */
                    $memberUser = $member->model;
                    $memberUser->setUserChannel();
                });

                return $channel;
            });
        }

        return $channel;
    }
}
