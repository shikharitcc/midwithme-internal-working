<?php

namespace Appetiser\Chat\Models;

use App\Enums\ChatStatusEnum;
use App\Enums\UserType;
use App\Models\Mum;
use App\Models\MumPairRequest;
use App\Models\StudentMidwife;
use Appetiser\Auth\Models\User;
use Appetiser\Blocking\Models\Traits\CanBeBlocked;
use Appetiser\Chat\Enums\ChannelType;
use Appetiser\Chat\Enums\MemberRole;
use Appetiser\Chat\Models\Traits\FilterChannelStatus;
use Appetiser\Chat\Models\Traits\InteractsWithChannelStatus;
use Appetiser\Chat\Models\Traits\InteractsWithMessage;
use Appetiser\Chat\Models\Traits\InteractWithChannelRequest;
use Appetiser\Reporting\Models\Traits\CanBeReported;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\SchemalessAttributes\Casts\SchemalessAttributes;
use Staudenmeir\EloquentEagerLimit\HasEagerLimit;
use Staudenmeir\EloquentJsonRelations\HasJsonRelationships;

/**
 * @property int $id
 * @property Collection<Member> $members
 */
class Channel extends Model implements HasMedia
{
    use CanBeBlocked;
    use CanBeReported;
    use FilterChannelStatus;
    use HasEagerLimit;
    use HasJsonRelationships {
        HasJsonRelationships::newHasOne insteadof HasEagerLimit;
        HasJsonRelationships::newHasOneThrough insteadof HasEagerLimit;
        HasJsonRelationships::newMorphOne insteadof HasEagerLimit;
        HasJsonRelationships::newHasMany insteadof HasEagerLimit;
        HasJsonRelationships::newHasManyThrough insteadof HasEagerLimit;
        HasJsonRelationships::newMorphMany insteadof HasEagerLimit;
    }
    use InteractsWithChannelStatus;
    use InteractsWithMedia;
    use InteractsWithMessage;
    use InteractWithChannelRequest;

    protected $table = 'chat_channels';

    protected $guarded = [];

    public $casts = [
        'meta' => SchemalessAttributes::class,
    ];

    protected $appends = [];

    protected static function booted(): void
    {
        static::creating(function (Model $model) {
            if (empty($model->channel_id)) {
                $model->channel_id = Str::uuid()->toString();
            }

            if (empty($model->slug)) {
                $model->slug = Str::uuid()->toString();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getChatStatusAttribute(): ?string
    {
        $user = auth()->user();
        if ($user && $this->relationLoaded('mumPairRequest') && $this->relationLoaded('lastMessage')) {
            if ($this->mumPairRequest) {
                if (! $this->mumPairRequest->declined_at && ! $this->mumPairRequest->accepted_at) {
                    return ChatStatusEnum::YOU_SENT_PAIR_REQUEST;
                }

                if ($this->mumPairRequest->declined_at) {
                    return ChatStatusEnum::DECLINED_PAIR_REQUEST;
                }
            }

            if ($this->lastMessage) {
                if ($this->lastMessage?->sender?->model_id != $user->id) {
                    return ChatStatusEnum::NEW_MESSAGE;
                }
                if ($this->lastMessage?->sender?->model_id == $user->id) {
                    return ChatStatusEnum::AWAITING_REPLY;
                }
            }
        }

        return null;
    }

    public function getOnlySenderMember(Message $message): EloquentCollection
    {
        return $this->members()
            ->where('id', $message->sender_id)
            ->get();
    }

    public function getOnlyRecipientMembers(Message $message): EloquentCollection
    {
        return $this->members()
            ->where('id', '!=', $message->sender_id)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'channel_id');
    }

    public function admins(): HasMany
    {
        return $this->hasMany(Member::class, 'channel_id')->whereJsonContains('meta->role', MemberRole::ADMIN);
    }

    public function mumPairRequest(): HasOne
    {
        return $this->hasOne(MumPairRequest::class, 'channel_id')
            ->withoutDeclined()
            ->withoutUnpaired()
            ->withoutAutoCancelled()
            ->orderByRaw('accepted_at IS NULL, accepted_at DESC')
            ->orderBy('created_at', 'DESC');
    }

    /*
    |--------------------------------------------------------------------------
    | Virtual Relationship
    |--------------------------------------------------------------------------
    */

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    /**
     * A virtual relationship to load members settings to current channel.
     */
    public function channelMemberDetail(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return 'Channel Name Not Set!';
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Include the channels that are accepted by user.
     */
    public function scopeExcludedUnAcceptedChannelBy(Builder $query, Model $user): void
    {
        $query->where(function ($query) use ($user) {
            $query->whereHas('channelRequest', function ($query) use ($user) {
                $query->whereIsSender($user);
                $query->orWhere(function ($query) use ($user) {
                    $query->WhereIsRecipient($user);
                    $query->WhereIsAccepted();
                });
            });
            $query->orDoesntHave('channelRequest');
        });
    }

    /**
     * Filter a channel that only has a conversation from users point of view since messages
     * are deleted on users end only.
     */
    public function scopeDoesntHaveEmptyConversationFor(Builder $query, Model $user): void
    {
        $query->whereHas('messages', function ($query) use ($user) {
            $query->excludeDeletedConversationFor($user);
            $query->whereNotBlockedFor($user);
        });
    }

    public function scopeWithLastMessage(Builder $query, ?callable $callback = null): void
    {
        $messageQuery = Message::query()
            ->select('id')
            ->whereColumn('channel_id', $this->qualifyColumn('id'));

        if ($callback) {
            $callback($messageQuery);
        }

        $query->addSelect(['last_message_id' => $messageQuery->latest()->take(1)])->with('lastMessage');
    }

    /**
     * Includes the channel member data for specified user.
     */
    public function scopeWithChannelMemberDetail(Builder $query, Model $user): void
    {
        $messageQuery = Member::query()
            ->select('id')
            ->whereColumn('channel_id', $this->qualifyColumn('id'))
            ->where('model_type', $user->getMorphClass())
            ->where('model_id', $user->getKey())
            ->take(1);

        $query->addSelect(['member_id' => $messageQuery->latest()->take(1)])->with('channelMemberDetail');
    }

    /**
     * Add a virtual property to identify if the current channel requires the current user's approval.
     */
    public function scopeWithChatRequiresApprovalBy(Builder $query, Model $user): void
    {
        $query->addSelect([
            'chat_requires_approval' => ChannelRequest::selectRaw('count(channel_id)')
                ->whereColumn('channel_id', $this->qualifyColumn('id'))
                ->where(function ($query) use ($user) {
                    $query->WhereIsRecipient($user);
                    $query->whereIsPending();
                })
                ->take(1),
        ]);

        $query->withCasts(['chat_requires_approval' => 'boolean']);
    }

    public function scopeWithMetaAttributes(): Builder
    {
        return $this->meta->modelScope();
    }

    public function scopeWhereHasMember(Builder $query, Model $user): Builder
    {
        return $query->whereHas('members', function ($query) use ($user) {
            $query->where('model_type', $user->getMorphClass());
            $query->where('model_id', $user->getKey());
        });
    }

    /**
     * This includes the dynamic attributes that are only available per user.
     */
    public function scopeWithSpecificAttributesForUser(Builder $query, Model $user): void
    {
        $query->with([
            'members' => function ($query) use ($user) {
                $query->with([
                    'model' => function ($query) {
                        $query->with('avatar');
                        $query->with(['accountable' => function (MorphTo $morphTo) {
                            $morphTo->constrain([
                                Mum::class => function ($query) {
                                    $query->with('currentMumPregnancy');
                                    // $query->with('mumPairRequest');
                                    $query->with('mumPairRequests');
                                    $query->with('acceptedMumPairRequest');
                                },
                            ]);
                            $morphTo->with('location');
                        }]);
                    },
                ]);
                $query->withoutUser($user);
                $query->limit(25);
            },
        ]);

        $query->withLastMessage(function ($query) use ($user) {
            $query->whereNotBlockedFor($user);
            $query->excludeDeletedConversationFor($user);
            $query->filterMessage($user);
        });

        $query->withUnreadCountByUser($user);

        $query->withChannelMemberDetail($user);

        $query->WithChatRequiresApprovalBy($user);

        $query->filterChannelStatus($user);
    }

    /**
     * Select channels that are direct only.
     */
    public function scopeIsDirectChannel(Builder $query): Builder
    {
        return $query->where('type', ChannelType::DIRECT);
    }

    /**
     * Filter the private channel between users.
     */
    public function scopeHasDirectChatBetween(Builder $query, Model $user, Model $otherUser): Builder
    {
        return $query->hasDirectChatAmong($user, $otherUser);
    }

    public function scopeHasDirectChatAmong(Builder $query, ...$members): Builder
    {
        return $query->where(function ($query) use ($members) {
            $query->isDirectChannel();
            $query->hasExactMembers($members);
        });
    }

    public function scopeHasMembers(Builder $query, ...$members): Builder
    {
        return $query->where(function ($query) use ($members) {
            foreach (Arr::flatten($members) as $member) {
                $query->whereHas('members', function ($query) use ($member) {
                    $query->where('model_type', $member->getMorphClass());
                    $query->where('model_id', $member->getKey());
                });
            }
        });
    }

    /**
     * Filter channels where exact count of members exists.
     */
    public function scopeHasExactMembers(Builder $query, ...$members): Builder
    {
        $members = $this->deduplicateMembers($members);

        return $query->where(function ($query) use ($members) {
            $query->hasMembers($members);
            $query->has('members', '=', $members->count());
        });
    }

    /**
     * Include the unread count for current channel.
     */
    public function scopeWithUnreadCountByUser(Builder $query, Model $user): void
    {
        $qualifiedChannelIdColumn = (new Message)->qualifyColumn('channel_id');

        $query->addSelect([
            'unread_count' => Message::selectRaw("count({$qualifiedChannelIdColumn}) as count")
                ->whereColumn($qualifiedChannelIdColumn, $this->qualifyColumn('id'))
                ->onlyUnreadMessageFor($user)
                ->take(1),
        ]);

        $query->withCasts(['unread_count' => 'integer']);
    }

    /**
     * Has unread count for current channel by student midwife member.
     */
    public function scopeHasUnreadCountByStudentMidwifeMember(Builder $query): void
    {
        $qualifiedChannelIdColumn = (new Message)->qualifyColumn('channel_id');

        $query->addSelect([
            'unread_count' => Message::selectRaw("count({$qualifiedChannelIdColumn}) as count")
                ->whereColumn($qualifiedChannelIdColumn, $this->qualifyColumn('id'))
                ->onlyUnreadMessageByStudentMidwifeMember()
                ->take(1),
        ]);

        $query->withCasts(['unread_count' => 'integer']);

        $query->having('unread_count', '>', 0);
    }

    /**
     * Has no active subscription by student midwife member.
     */
    public function scopeHasNoActiveSubscriptionByStudentMidwifeMember(Builder $query): void
    {
        $query->whereHas('members.model', function (Builder $query) {
            $query->where('accountable_type', UserType::STUDENT_MIDWIFE);
            $query->hasNoActiveSubscription();
        });
    }

    /**
     * Include the last read at of the specified user.
     */
    public function scopeWithLastReadAtByUser(Builder $query, Model $user): void
    {
        $query->addSelect([
            'last_read_at' => Member::select('last_read_at')
                ->whereColumn((new Member)->qualifyColumn('channel_id'), $this->qualifyColumn('id'))
                ->where('model_type', $user->getMorphClass())
                ->where('model_id', $user->getKey())
                ->take(1),
        ]);

        $query->withCasts(['last_read_at' => 'datetime']);
    }

    public function scopeExcludeIfDeclinedMumPairRequest(Builder $query): void
    {
        $query->where(function ($query) {
            $query->whereHas('mumPairRequest', function (Builder $query) {
                $query->withoutDeclined();
            });
            $query->orWhereDoesntHave('mumPairRequest');
        });
    }

    /**
     * eliminate duplicate or redundant information
     *
     * @param  Model  ...$members
     */
    protected function deduplicateMembers(...$members): Collection
    {
        $members = Arr::flatten($members);

        return collect($members)
            ->unique(function (Model $member) {
                return $member->getMorphClass().':'.$member->getKey();
            });
    }

    /**
     * Add members to a channel.
     *
     * @param  Model  ...$members
     * @return void
     */
    public function addMembers(...$members)
    {
        DB::transaction(function () use ($members) {
            collect(Arr::flatten($members))
                ->unique(function ($member) {
                    return $member->getKey();
                })
                ->map(function ($member) {
                    $this->addMember($member);
                });
        });
    }

    public function addMember(Model $model): void
    {
        Member::unguarded(function () use ($model) {
            Member::query()
                ->withTrashed()
                ->updateOrCreate(
                    [
                        'channel_id' => $this->getKey(),
                        'model_type' => $model->getMorphClass(),
                        'model_id' => $model->getKey(),
                    ],
                    [
                        'deleted_at' => null,
                    ]
                );
        });
    }

    public function removeMember(Model $model): int
    {
        return $this->members()
            ->where('model_type', $model->getMorphClass())
            ->where('model_id', $model->getKey())
            ->delete();
    }

    /**
     * Get the channel member detail of the user.
     */
    public function getMemberDetail(Model $model): ?Member
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->members()
            ->where('model_type', $model->getMorphClass())
            ->where('model_id', $model->getKey())
            ->first();
    }

    public function isMemberAnAdmin($model): bool
    {
        $memberDetail = $this->getMemberDetail($model);

        return data_get($memberDetail, 'meta.is_initiator') || data_get(
            $memberDetail,
            'meta.role',
            MemberRole::MEMBER
        ) === MemberRole::ADMIN;
    }

    /**
     * Set the user as the admin of the channel
     */
    public function setAsAdmin($model)
    {
        $this->getMemberDetail($model)?->setAsAdmin();
    }

    /**
     * Remove the user as the admin of the channel
     */
    public function removeAdmin(Model $model): void
    {
        $this->getMemberDetail($model)?->setAsMember();
    }

    /**
     * Return the channel name to be use for ably channel.
     */
    public function getChannelName(): string
    {
        return $this->channel_id;
    }

    /**
     * Update the last activity of the channel.
     */
    public function updateLastActivity(): bool
    {
        $this->last_activity_at = now();

        return $this->save();
    }

    /**
     * Checks if a certain used muted the current channel.
     */
    public function isMutedFor(Model $user): bool
    {
        return $this->members()
            ->where('model_type', $user->getMorphClass())
            ->where('model_id', $user->getKey())
            ->whereNotNull('muted_at')
            ->exists();
    }

    public function hasMember(Model $member): bool
    {
        return $this->members()
            ->where('model_type', $member->getMorphClass())
            ->where('model_id', $member->getKey())
            ->exists();
    }

    public function getPrivateChannelMember(): Member
    {
        return $this->members()->whereNull('meta')->first();
    }

    public function getPrivateChannelAdmin(): Member
    {
        return $this->members()->whereJsonContains('meta->is_initiator', true)->first();
    }

    public function getCounterpartUser(User $withoutUser): User
    {
        /** @var Member $counterpartMember */
        $counterpartMember = $this->members()
            ->withoutUser($withoutUser)
            ->first();

        /** @var User $memberUser */
        $memberUser = $counterpartMember->model;

        return $memberUser;
    }
}
