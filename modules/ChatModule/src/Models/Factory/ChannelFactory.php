<?php

namespace Appetiser\Chat\Models\Factory;

use Appetiser\Chat\Enums\ChannelType;
use Appetiser\Chat\Enums\ChannelVisibility;
use Appetiser\Chat\Models\Channel;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Traits\Conditionable;

class ChannelFactory
{
    use Conditionable;

    protected $members = [];

    protected $label = null;

    protected $description = null;

    protected $type = 'group';

    protected $channel = null;

    protected $meta = [];

    protected $visibility;

    protected $slug;

    /**
     * Create instance of class.
     */
    public static function make(): self
    {
        return new self;
    }

    /**
     * Create instance of class with group type
     *
     * @param [type] ...$members
     */
    public static function createGroupChatWith(...$members): ChannelFactory
    {
        return self::make()
            ->withType(ChannelType::GROUP)
            ->addMembers($members);
    }

    /**
     * Create instance of class with direct type
     *
     * @param [type] ...$members
     */
    public static function createDirectChatWith(...$members): ChannelFactory
    {
        return self::make()
            ->withType(ChannelType::DIRECT)
            ->addMembers($members);
    }

    /**
     * Set the type of the channel
     */
    public function withType(string $type): self
    {
        throw_unless(in_array($type, ChannelType::getValues()), Exception::class, 'Invalid channel type.');

        $this->type = $type;

        return $this;
    }

    public function withSlug(string $slug)
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * Set additional meta.
     *
     * @return self
     */
    public function withMeta(array $meta)
    {
        $this->meta = $meta;

        return $this;
    }

    /**
     * Mark visibility as public
     *
     * @return self
     */
    public function asPublic()
    {
        $this->visibility = ChannelVisibility::PUBLIC;

        return $this;
    }

    /**
     * Add members to the channel
     *
     * @param [type] ...$members
     */
    public function addMembers(...$members): self
    {
        foreach (Arr::flatten($members) as $member) {
            $this->addMember($member);
        }

        return $this;
    }

    /**
     * Add a member to a channel
     *
     * @return void
     */
    public function addMember(Model $member)
    {
        $this->members[] = $member;

        return $this;
    }

    /**
     * Set the label of the channel
     *
     * @return self
     */
    public function withLabel(?string $label = null)
    {
        $this->label = $label;

        return $this;
    }

    /**
     * Set the description of the channel.
     *
     * @return self
     */
    public function withDescription(?string $description = null)
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Save the channel.
     *
     * @return Channel
     */
    public function save()
    {
        return DB::transaction(function () {
            $channel = new Channel;
            $channel->type = $this->type;

            $channel->meta->set(
                array_merge($this->meta, [
                    'label' => $this->label,
                    'description' => $this->description,
                ])
            );

            if ($this->type !== ChannelType::DIRECT && filled($this->visibility)) {
                $channel->visibility = $this->visibility;
            }

            if (filled($this->slug)) {
                $channel->slug = Str::slug($this->slug);
            }

            $channel->save();

            $channel->addMembers($this->members);

            $channel->setStatusActive();

            return $channel;
        });
    }
}
