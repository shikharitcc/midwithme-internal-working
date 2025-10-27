<?php

namespace App\Http\Requests;

use Appetiser\Media\Enums\MediaCollectionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactSubmissionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|string|max:255|email',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',

            'media_ids' => 'sometimes|array|max:5',
            'media_ids.*' => [Rule::exists('media', 'id')
                ->where(fn ($query) => $query->where('collection_name', MediaCollectionType::UNASSIGNED)),
            ],
        ];
    }
}
