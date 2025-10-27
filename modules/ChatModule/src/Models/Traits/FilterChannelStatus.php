<?php

namespace Appetiser\Chat\Models\Traits;

use App\Enums\ChatChannelStatusType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait FilterChannelStatus
{
    public function scopeFilterChannelStatus(Builder $query, Model $model)
    {
        $query->where(function ($query) use ($model) {
            $query->orWhere(function ($query) use ($model) {
                $query->filterChannelStatusForAdmin($model);
            });
            $query->orWhere(function ($query) use ($model) {
                $query->filterChannelStatusForMembers($model);
            });
        });
    }

    public function scopeFilterChannelStatusForAdmin(Builder $query, Model $model): void
    {
        $query->whereHas('members', function ($query) use ($model) {
            $query->where('model_type', $model->getMorphClass());
            $query->where('model_id', $model->getKey());
            $query->whereJsonContains('meta->is_initiator', true);
        });
        $query->whereHas('currentChannelStatus', function (Builder $query) {
            $query->whereIn('status', [ChatChannelStatusType::ACTIVE, ChatChannelStatusType::DISABLED]);
        });
    }

    public function scopeFilterChannelStatusForMembers(Builder $query, Model $model): void
    {
        $query->whereHas('members', function ($query) use ($model) {
            $query->where('model_type', $model->getMorphClass());
            $query->where('model_id', $model->getKey());
            $query->whereNull('meta');
        });
        $query->whereHas('currentChannelStatus', function (Builder $query) {
            $query->where('status', ChatChannelStatusType::ACTIVE);
        });
    }
}
