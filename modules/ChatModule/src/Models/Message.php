<?php

namespace Appetiser\Chat\Models;

use App\Enums\ChatMessageType;
use App\Enums\UserType;
use App\Models\Traits\CanBeHidden;
use App\Services\DateFormatter;
use Appetiser\Auth\Models\User;
use Appetiser\Blocking\Models\Traits\CanBeBlocked;
use Appetiser\Chat\Models\Traits\FilterMessage;
use Appetiser\Chat\Models\Traits\HasLinkPreview;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Staudenmeir\EloquentEagerLimit\HasEagerLimit;

/**
 * @property int $channel_id
 * @property Channel $channel
 * @property Member $sender
 */
class Message extends Model implements HasMedia
{
    use CanBeBlocked;
    use FilterMessage;
    use HasEagerLimit;
    use HasLinkPreview;
    use InteractsWithMedia;
    use SoftDeletes;
    use CanBeHidden;

    protected $table = 'chat_messages';

    protected $guarded = [];

    protected $casts = [
        'is_only_shown_to_sender' => 'boolean',
        'is_only_shown_to_recipient' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'formatted_data',
        'formatted_created_at',
        'formatted_updated_at',
    ];

    /**
     * Include the sender and avatar
     *
     * @var array
     */
    protected $with = ['sender.model.avatar', 'attachments'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionType::ATTACHMENT);
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class, 'channel_id');
    }

    public function sender(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Media::class, 'model')->where('collection_name', MediaCollectionType::ATTACHMENT);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeOnlyUnreadMessageFor(Builder $query, Model $user): void
    {
        $membersTable = (new Member)->getTable();
        $messagesTable = $this->getTable();

        $query->join($membersTable, "{$messagesTable}.channel_id", '=', "{$membersTable}.channel_id")
            ->where(function ($query) use ($user, $membersTable) {
                $query->where("$membersTable.model_type", $user->getMorphClass());
                $query->where("$membersTable.model_id", $user->getKey());
            })
            ->where(function ($query) use ($messagesTable, $membersTable) {
                $query->whereRaw("{$messagesTable}.created_at > {$membersTable}.last_read_at");
                $query->orWhereRaw("{$membersTable}.last_read_at is null");
            });

        if (is_null($query->getQuery()->columns)) {
            $query->select($query->getModel()->qualifyColumn('*'));
        }
    }

    public function scopeOnlyUnreadMessageByStudentMidwifeMember(Builder $query): void
    {
        $usersTable = (new User)->getTable();
        $membersTable = (new Member)->getTable();
        $messagesTable = $this->getTable();

        $query->join($membersTable, "{$messagesTable}.channel_id", '=', "{$membersTable}.channel_id")
            ->join($usersTable, "{$usersTable}.id", '=', "{$membersTable}.model_id")
            ->where("{$usersTable}.accountable_type", UserType::STUDENT_MIDWIFE)
            ->where(function ($query) use ($messagesTable, $membersTable) {
                $query->whereRaw("{$messagesTable}.created_at > {$membersTable}.last_read_at");
                $query->orWhereRaw("{$membersTable}.last_read_at is null");
            });

        if (is_null($query->getQuery()->columns)) {
            $query->select($query->getModel()->qualifyColumn('*'));
        }
    }

    public function scopeWithIsReadByUser(Builder $query, Model $user): void
    {
        $query->addSelect([
            'is_read' => Member::selectRaw(
                'COALESCE('.$this->qualifyColumn('created_at').'<= `last_read_at`, 0) as is_read'
            )
                ->whereColumn((new Member)->qualifyColumn('channel_id'), $this->qualifyColumn('channel_id'))
                ->where('model_type', $user->getMorphClass())
                ->where('model_id', $user->getKey())
                ->take(1),
        ]);

        $query->withCasts(['is_read' => 'boolean']);
    }

    /**
     * Exclude the messages starting from the date where user triggers to delete the channel conversation.
     */
    public function scopeExcludeDeletedConversationFor(Builder $query, Model $model): void
    {
        $query->where(function ($query) use ($model) {
            $query->where('created_at', '>=', function ($query) use ($model) {
                $memberModel = new Member;
                $channelModel = new Channel;

                /**
                 * Since date comparison fails when the second value is null,
                 * we will  use the created_at of our channel as default date.
                 *
                 * If you want to hide all the messages before the member joins,
                 * you can swap it with the created_at from the members table.
                 */
                $query->selectRaw(
                    DB::raw('COALESCE(`conversation_deleted_at`, '.$channelModel->qualifyColumn('created_at').')')
                )
                    ->from($memberModel->getTable())
                    ->join(
                        $channelModel->getTable(),
                        $memberModel->qualifyColumn('channel_id'),
                        '=',
                        $channelModel->qualifyColumn('id')
                    )
                    ->whereColumn($memberModel->qualifyColumn('channel_id'), '=', $this->qualifyColumn('channel_id'))
                    ->where('model_type', $model->getMorphClass())
                    ->where('model_id', $model->getKey())
                    ->take(1);
            });
        });
    }

    public function isSender(Model $model): bool
    {
        return $this->sender_type === $model->getMorphClass() && $this->sender_id === $model->getKey();
    }

    public function defaultMessage(string $name): string
    {
        return "Hey {$name}, I'd love to chat with you.";
    }

    public function getFormattedDataAttribute(): string|array
    {
        if ($this->type == ChatMessageType::JSON) {
            return json_decode($this->data, true);
        }

        return $this->data;
    }

    public function getFormattedCreatedAtAttribute(): string
    {
        $defaultTimezone = config('app.default_timezone_for_frontend');

        $date = $this->created_at->setTimezone($defaultTimezone);

        return (new DateFormatter)->format($date);
    }

    public function getFormattedUpdatedAtAttribute(): string
    {
        $defaultTimezone = config('app.default_timezone_for_frontend');

        $date = $this->updated_at->setTimezone($defaultTimezone);

        return (new DateFormatter)->format($date);
    }
}
