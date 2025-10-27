<?php

namespace Appetiser\Chat\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait FilterMessage
{
    public function scopeFilterMessage(Builder $query, Model $model): void
    {
        $query->where(function (Builder $query) use ($model) {
            $query->orWhere(function (Builder $query) use ($model) {
                $query->filterMessageToSender($model);
            });
            $query->orWhere(function (Builder $query) use ($model) {
                $query->filterMessageToRecipient($model);
            });
        });
    }

    public function scopeFilterMessageToSender(Builder $query, Model $model): void
    {
        $query->whereHas('sender', function (Builder $query) use ($model) {
            $query->where('model_type', $model->getMorphClass());
            $query->where('model_id', $model->getKey());
        });
        $query->whereIn('is_only_shown_to_sender', [true, false]);
        $query->where('is_only_shown_to_recipient', false);
    }

    public function scopeFilterMessageToRecipient(Builder $query, Model $model): void
    {
        $query->whereHas('sender', function (Builder $query) use ($model) {
            $query->where('model_type', '=', $model->getMorphClass());
            $query->where('model_id', '!=', $model->getKey());
        });
        $query->where('is_only_shown_to_sender', false);
        $query->whereIn('is_only_shown_to_recipient', [true, false]);
    }
}
