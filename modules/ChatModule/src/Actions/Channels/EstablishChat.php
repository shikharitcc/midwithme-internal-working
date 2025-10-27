<?php

namespace Appetiser\Chat\Actions\Channels;

use Appetiser\Chat\Facades\Chat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Traits\Conditionable;

abstract class EstablishChat
{
    use Conditionable;

    protected ?Model $initiator;

    protected ?Collection $members;

    public function withMembers(...$members): EstablishChat
    {
        $this->members = Collection::wrap($members)->flatten();

        return $this;
    }

    public function withInitiator(Model $initiator): EstablishChat
    {
        $this->initiator = $initiator;

        return $this;
    }

    protected function getMemberIds(): Collection
    {
        return $this->members->when(filled($this->initiator), function ($collection) {
            return $collection->merge($this->initiator->getKey());
        })
            ->map(function ($member) {
                return $member instanceof Model ? $member->getKey() : $member;
            });
    }

    protected function getMembersAsUserModel(): Collection
    {
        return app(Chat::userModelClass())
            ->newQuery()
            ->whereIn('id', $this->getMemberIds()->toArray())
            ->get();
    }
}
