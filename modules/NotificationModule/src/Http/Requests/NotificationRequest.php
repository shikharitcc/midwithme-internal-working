<?php

namespace Appetiser\Notification\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NotificationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'notification_id' => [
                'required',
                Rule::exists('notifications', 'id')
                    ->where(fn (Builder $query) => $query->where('notifiable_id', auth()->id())
                    ),
            ],
        ];
    }
}
