<?php

namespace Appetiser\Chat\Providers;

use Ably\Laravel\Facades\Ably;
use App\Support\Models;
use Appetiser\Chat\Channels\UserAblyChannel;
use Appetiser\Chat\ChatManager;
use Appetiser\Chat\Events\LastReadUpdated;
use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Http\Resources\MemberResource;
use Appetiser\Chat\Http\Resources\MessageResource;
use Appetiser\Chat\Listeners\BroadcastLastReadUpdatedToUserChannel;
use Appetiser\Chat\Listeners\BroadcastMessageCreated;
use Appetiser\Chat\Listeners\BroadcastMessageToChannel;
use Appetiser\Chat\Listeners\BroadcastMessageToUserChannel;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Member;
use Appetiser\Chat\Models\Message;
use Illuminate\Support\Facades\Event;
use Konekt\Concord\BaseBoxServiceProvider;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->registerConfigFiles();
        $this->registerResources();
        $this->registerEvents();

        $this->app->singleton(ChatManager::class, function () {
            return new ChatManager(Ably::getFacadeRoot());
        });

        $this->app->bind(UserAblyChannel::class, function () {
            return new UserAblyChannel(Ably::getFacadeRoot());
        });
    }

    public function boot(): void
    {
        parent::boot();
    }

    protected function registerResources(): void
    {
        Models::registerModel(Channel::class, ChannelResource::class, 'channels');
        Models::registerModel(Member::class, MemberResource::class, 'members');
        Models::registerModel(Message::class, MessageResource::class, 'messages');
    }

    protected function registerEvents(): void
    {
        Event::listen(MessageCreated::class, [BroadcastMessageCreated::class, 'handle']);
        Event::listen(MessageCreated::class, [BroadcastMessageToChannel::class, 'handle']);
        Event::listen(MessageCreated::class, [BroadcastMessageToUserChannel::class, 'handle']);

        Event::listen(LastReadUpdated::class, [BroadcastLastReadUpdatedToUserChannel::class, 'handle']);
    }

    protected function registerConfigFiles(): void
    {
        if (! app()->configurationIsCached()) {
            $this->mergeConfigFrom(__DIR__.'/../resources/config/ably.php', 'ably');
        }
    }
}
