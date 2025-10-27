<?php

namespace Appetiser\Notification\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReadNotificationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'notification_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'notification_ids.*' => [
                'required',
                Rule::exists('notifications', 'id')
                    ->where(fn (Builder $query) => $query->where('notifiable_id', auth()->id())
                    ),
            ],
        ];
    }
}
